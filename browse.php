<?php
$page_title = 'Browse Programmes';
require_once 'header.php';
?>
<div class="step-card">
    <h2>All Programmes (2026)</h2>
    <input type="text" id="search" placeholder="Search programmes..." style="margin: 20px 0; width: 100%; padding: 12px; border-radius: 20px; border: 1px solid #ccc;">
    <div id="faculty-tabs" style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px;"></div>
    <div id="programme-list" class="browse-grid"></div>
</div>

<style>
    .fac-tab {
        padding: 8px 16px;
        border-radius: 40px;
        border: 1px solid #991b1b;
        background: white;
        color: #991b1b;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s;
    }
    .fac-tab:hover {
        background: #fee2e2;
        transform: translateY(-2px);
    }
    .fac-tab.active {
        background: #991b1b;
        color: white;
        border-color: #991b1b;
        box-shadow: 0 2px 8px rgba(153,27,27,0.3);
    }
    .prog-card.disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
</style>

<script>
let programmes = [];

async function loadProgrammes() {
    const res = await fetch('api.php?action=get_programmes');
    programmes = await res.json();
    renderBrowse();
}

function renderBrowse() {
    const faculties = {};
    programmes.forEach(p => {
        if (!faculties[p.fac_code]) faculties[p.fac_code] = [];
        faculties[p.fac_code].push(p);
    });
    const tabsDiv = document.getElementById('faculty-tabs');
    tabsDiv.innerHTML = `<button class="fac-tab active" data-fac="all">All</button>` +
        Object.keys(faculties).map(f => `<button class="fac-tab" data-fac="${f}">${faculties[f][0].fac_name || f}</button>`).join('');
    
    document.querySelectorAll('.fac-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            const fac = btn.getAttribute('data-fac');
            filterByFaculty(fac);
            document.querySelectorAll('.fac-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });
    filterByFaculty('all');
}

function filterByFaculty(fac) {
    let filtered = programmes;
    if (fac !== 'all') filtered = programmes.filter(p => p.fac_code === fac);
    const listDiv = document.getElementById('programme-list');
    listDiv.innerHTML = filtered.map(p => {
        const hasDirect = !!p.overall_pts;
        const disabledClass = hasDirect ? '' : 'disabled';
        const cursorStyle = hasDirect ? 'pointer' : 'not-allowed';
        return `
            <div class="prog-card ${disabledClass}" data-id="${p.id}" data-has-direct="${hasDirect}" style="cursor:${cursorStyle};">
                <strong style="font-size:1.2rem;">${escapeHtml(p.name)}</strong><br>
                <span class="badge">${hasDirect ? p.overall_pts+' pts' : 'No direct entry'}</span>
                ${p.programme_pts ? `<span class="badge">Prog: ${p.programme_pts} pts</span>` : ''}
                ${p.min_english ? `<span class="badge">Eng ${p.min_english}</span>` : ''}
                ${p.min_maths ? `<span class="badge">Maths ${p.min_maths}</span>` : ''}
            </div>
        `;
    }).join('');

    // Attach click handlers
    document.querySelectorAll('.prog-card').forEach(card => {
        card.addEventListener('click', (e) => {
            const programmeId = card.getAttribute('data-id');
            const hasDirect = card.getAttribute('data-has-direct') === 'true';
            if (!hasDirect) {
                alert("This programme does not have direct entry requirements.\nEligibility checking is not available for this programme.");
                // Do NOT redirect – stay on browse page
                return;
            }
            // Only redirect if direct entry exists
            window.location.href = `check.php?prog_id=${programmeId}`;
        });
    });
}

function escapeHtml(str) {
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

document.getElementById('search').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    const filtered = programmes.filter(p => p.name.toLowerCase().includes(query));
    const listDiv = document.getElementById('programme-list');
    listDiv.innerHTML = filtered.map(p => {
        const hasDirect = !!p.overall_pts;
        const disabledClass = hasDirect ? '' : 'disabled';
        const cursorStyle = hasDirect ? 'pointer' : 'not-allowed';
        return `
            <div class="prog-card ${disabledClass}" data-id="${p.id}" data-has-direct="${hasDirect}" style="cursor:${cursorStyle};">
                <strong>${escapeHtml(p.name)}</strong><br>
                <span class="badge">${hasDirect ? p.overall_pts+' pts' : 'No direct entry'}</span>
            </div>
        `;
    }).join('');
    // Re-attach handlers
    document.querySelectorAll('.prog-card').forEach(card => {
        card.addEventListener('click', (e) => {
            const programmeId = card.getAttribute('data-id');
            const hasDirect = card.getAttribute('data-has-direct') === 'true';
            if (!hasDirect) {
                alert("This programme does not have direct entry requirements.\nEligibility checking is not available for this programme.");
                return;
            }
            window.location.href = `check.php?prog_id=${programmeId}`;
        });
    });
});

loadProgrammes();
</script>
<?php require_once 'footer.php'; ?>