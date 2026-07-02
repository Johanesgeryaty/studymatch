// ==========================================
// StudyMatch — Discover, Swipe, & Match JS
// ==========================================

document.addEventListener('DOMContentLoaded', () => {
    // Initial fetch of sidebar data
    fetchMatches();
    fetchRequests();
});

// Helper for CSRF Token
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

// Switch between Matches and Requests tabs in Sidebar
function switchTab(tab) {
    const tabMatches = document.getElementById('tabMatches');
    const tabRequests = document.getElementById('tabRequests');
    const matchesList = document.getElementById('matchesList');
    const requestsList = document.getElementById('requestsList');

    if (tab === 'matches') {
        tabMatches.classList.add('active');
        tabRequests.classList.remove('active');
        matchesList.style.display = 'block';
        requestsList.style.display = 'none';
        fetchMatches();
    } else {
        tabMatches.classList.remove('active');
        tabRequests.classList.add('active');
        matchesList.style.display = 'none';
        requestsList.style.display = 'block';
        fetchRequests();
    }
}

// Fetch Mutual Matches for Sidebar
function fetchMatches() {
    fetch('/matches', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const container = document.getElementById('matchesContainer');
            const countLabel = document.getElementById('matchesCount');
            
            // Update label count
            countLabel.textContent = `${data.matches.length} MUTUAL`;

            if (data.matches.length === 0) {
                container.innerHTML = `<div class="sm-sidebar-empty">Belum ada match</div>`;
                return;
            }

            container.innerHTML = data.matches.map(match => {
                const initials = match.name.split(' ').map(w => w[0]).slice(0,2).join('').toUpperCase();
                const avatarHtml = match.foto 
                    ? `<img src="${match.foto}" alt="${match.name}" />`
                    : `<span>${initials}</span>`;

                return `
                    <div class="sm-match-item" onclick="window.location.href='/discover/${match.id}'">
                        <div class="sm-match-avatar" style="background: linear-gradient(135deg, #6c5ce7, #a29bfe);">
                            ${avatarHtml}
                        </div>
                        <div class="sm-match-info">
                            <div class="sm-match-name">${match.name}</div>
                            <div class="sm-match-uni">${match.university}</div>
                        </div>
                    </div>
                `;
            }).join('');
        }
    })
    .catch(err => console.error('Error fetching matches:', err));
}

// Fetch Incoming Requests for Sidebar
function fetchRequests() {
    fetch('/requests', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const container = document.getElementById('requestsContainer');
            const badge = document.getElementById('requestBadge');

            // Update badge count
            if (data.requests.length > 0) {
                badge.textContent = data.requests.length;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }

            if (data.requests.length === 0) {
                container.innerHTML = `<div class="sm-sidebar-empty">Tidak ada request</div>`;
                return;
            }

            container.innerHTML = data.requests.map(req => {
                const initials = req.name.split(' ').map(w => w[0]).slice(0,2).join('').toUpperCase();
                const avatarHtml = req.foto 
                    ? `<img src="${req.foto}" alt="${req.name}" />`
                    : `<span>${initials}</span>`;

                return `
                    <div class="sm-request-item">
                        <div class="sm-request-top">
                            <div class="sm-match-avatar" style="background: linear-gradient(135deg, #fd79a8, #fd9ff8);">
                                ${avatarHtml}
                            </div>
                            <div class="sm-match-info" style="flex: 1;">
                                <div class="sm-match-name">${req.name}</div>
                                <div class="sm-match-uni">${req.university}</div>
                            </div>
                        </div>
                        <div class="sm-request-actions">
                            <button class="sm-req-btn sm-req-btn-pass" onclick="requestPass(${req.id})">
                                <i class="bi bi-x"></i> Pass
                            </button>
                            <button class="sm-req-btn sm-req-btn-like" onclick="requestLike(${req.id})">
                                <i class="bi bi-heart-fill"></i> Like
                            </button>
                            <button class="sm-req-btn sm-req-btn-detail" onclick="window.location.href='/discover/${req.id}'">
                                <i class="bi bi-person"></i> Detail
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }
    })
    .catch(err => console.error('Error fetching requests:', err));
}

// Swipe Like (Discover Card)
function swipeLike(targetId) {
    const card = document.getElementById('discoverCard');
    if (card) {
        card.classList.add('card-exit');
    }

    fetch(`/swipe/${targetId}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Trigger match modal if mutual match
            if (data.is_match) {
                const matchModal = new bootstrap.Modal(document.getElementById('matchModal'));
                matchModal.show();
            }

            setTimeout(() => {
                updateDiscoverCard(data.next_user);
                fetchMatches();
                fetchRequests();
            }, 300);
        } else {
            if (card) card.classList.remove('card-exit');
            alert(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(err => {
        if (card) card.classList.remove('card-exit');
        console.error('Error swiping like:', err);
    });
}

// Swipe Pass (Discover Card)
function swipePass(targetId) {
    const card = document.getElementById('discoverCard');
    if (card) {
        card.classList.add('card-exit');
    }

    fetch(`/swipe/${targetId}/pass`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            setTimeout(() => {
                updateDiscoverCard(data.next_user);
                fetchRequests();
            }, 300);
        } else {
            if (card) card.classList.remove('card-exit');
            alert(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(err => {
        if (card) card.classList.remove('card-exit');
        console.error('Error swiping pass:', err);
    });
}

// Detail View Like button
function detailSwipeLike(targetId) {
    fetch(`/swipe/${targetId}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (data.is_match) {
                const matchModal = new bootstrap.Modal(document.getElementById('matchModal'));
                matchModal.show();
            } else {
                window.location.href = '/discover';
            }
        } else {
            alert(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(err => console.error('Error swiping like:', err));
}

// Detail View Skip button
function detailSwipePass(targetId) {
    fetch(`/swipe/${targetId}/pass`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/discover';
        } else {
            alert(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(err => console.error('Error swiping pass:', err));
}

// Request Action: Like (from sidebar list)
function requestLike(targetId) {
    fetch(`/swipe/${targetId}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (data.is_match) {
                const matchModal = new bootstrap.Modal(document.getElementById('matchModal'));
                matchModal.show();
            }
            fetchMatches();
            fetchRequests();
            // If the currently shown discover card is the same user, refresh it
            const currentCard = document.getElementById('discoverCard');
            if (currentCard && parseInt(currentCard.getAttribute('data-user-id')) === targetId) {
                updateDiscoverCard(data.next_user);
            }
        } else {
            alert(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(err => console.error('Error request like:', err));
}

// Request Action: Pass (from sidebar list)
function requestPass(targetId) {
    fetch(`/swipe/${targetId}/pass`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            fetchRequests();
            // If the currently shown discover card is the same user, refresh it
            const currentCard = document.getElementById('discoverCard');
            if (currentCard && parseInt(currentCard.getAttribute('data-user-id')) === targetId) {
                updateDiscoverCard(data.next_user);
            }
        } else {
            alert(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(err => console.error('Error request pass:', err));
}

// Helper to Update Discover Card HTML dynamically without reload
function updateDiscoverCard(nextUser) {
    const discoverArea = document.getElementById('discoverArea');
    if (!discoverArea) return;

    if (!nextUser) {
        discoverArea.innerHTML = `
            <div class="discover-empty" id="discoverEmpty">
                <div class="de-icon">
                    <i class="bi bi-search-heart"></i>
                </div>
                <h4>Belum Ada Rekomendasi</h4>
                <p>Tidak ada rekomendasi partner belajar saat ini. Coba lagi nanti!</p>
            </div>
        `;
        return;
    }

    const photoHtml = nextUser.foto
        ? `<img src="${nextUser.foto}" alt="${nextUser.name}" />`
        : `<div class="dc-photo-placeholder"><i class="bi bi-person-fill"></i></div>`;

    discoverArea.innerHTML = `
        <div class="discover-card" id="discoverCard" data-user-id="${nextUser.id}">
            <!-- Foto -->
            <div class="dc-photo">
                ${photoHtml}
            </div>

            <!-- Info -->
            <div class="dc-info">
                <h3 class="dc-name">${nextUser.name}</h3>
                <p class="dc-compat">${nextUser.compatibility_score}% Compatibility</p>

                <div class="dc-detail-row">
                    <i class="bi bi-geo-alt"></i>
                    <span>${nextUser.university}</span>
                </div>
                <div class="dc-detail-row">
                    <i class="bi bi-mortarboard"></i>
                    <span>${nextUser.major} · Semester ${nextUser.semester}</span>
                </div>
            </div>

            <!-- Buttons -->
            <div class="dc-actions">
                <button class="dc-btn dc-btn-pass" onclick="swipePass(${nextUser.id})" title="Pass">
                    <i class="bi bi-x-lg"></i>
                </button>
                <button class="dc-btn dc-btn-detail" onclick="window.location.href='/discover/${nextUser.id}'" title="Detail">
                    <i class="bi bi-person"></i>
                </button>
                <button class="dc-btn dc-btn-like" onclick="swipeLike(${nextUser.id})" title="Like">
                    <i class="bi bi-heart-fill"></i>
                </button>
            </div>
        </div>

        <!-- Progress dots -->
        <div class="dc-progress">
            <span class="dc-dot active"></span>
            <span class="dc-dot"></span>
            <span class="dc-dot"></span>
        </div>
    `;
}
