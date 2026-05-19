<?php
$page_title = 'My Saved Results';
require_once 'header.php';
?>
<div class="step-card">
    <h2>My Eligibility Check History</h2>
    <div id="resultsList" style="margin-top: 24px;">
        <p>Loading your saved results...</p>
    </div>
</div>

<script>
// Grade comparison helper (same logic as in check.php)
function isGradeBetterOrEqual(actualGradeLetter, requiredGrade) {
    const gradeOrder = ['A*','A','B','C','D','E','O/S','F','U','G'];
    const actualIdx = gradeOrder.indexOf(actualGradeLetter.toUpperCase());
    const requiredIdx = gradeOrder.indexOf(requiredGrade.toUpperCase());
    if (actualIdx === -1) return false;
    return actualIdx <= requiredIdx;
}

// Recalculate detailed eligibility for one saved result
function computeDetails(result) {
    const subjects = result.subjects;          // array of {name, grade, points}
    const prog = {
        overall_pts: result.prog_overall_pts,
        programme_pts: result.prog_programme_pts,
        min_english: result.min_english,
        min_maths: result.min_maths
    };

    let meetsOverall = true, meetsProgrammePoints = true;
    let meetsEnglish = true, englishMsg = '';
    let meetsMaths = true, mathsMsg = '';

    // 1. Overall points requirement
    if (prog.overall_pts && result.total_points < prog.overall_pts) {
        meetsOverall = false;
    }

    // 2. Programme-specific points requirement
    if (prog.programme_pts && result.total_points < prog.programme_pts) {
        meetsProgrammePoints = false;
    }

    // 3. English requirement
    if (prog.min_english) {
        const englishSubj = subjects.find(s => s.name.toLowerCase() === 'english');
        if (!englishSubj) {
            meetsEnglish = false;
            englishMsg = `Missing English subject (required grade ${prog.min_english} or better)`;
        } else {
            const actualGrade = englishSubj.grade;
            // Convert NSC numeric grade to letter for comparison if needed
            let compareGrade = actualGrade;
            if (result.syllabus === 'NSC' && !isNaN(actualGrade)) {
                const nscMap = { '7':'A','6':'B','5':'C','4':'D','3':'E','2':'F','1':'G' };
                compareGrade = nscMap[actualGrade] || actualGrade;
            }
            if (!isGradeBetterOrEqual(compareGrade, prog.min_english)) {
                meetsEnglish = false;
                englishMsg = `English grade ${actualGrade} is below required ${prog.min_english}`;
            }
        }
    }

    // 4. Mathematics requirement
    if (prog.min_maths) {
        const mathsSubj = subjects.find(s => s.name.toLowerCase() === 'mathematics');
        if (!mathsSubj) {
            meetsMaths = false;
            mathsMsg = `Missing Mathematics subject (required grade ${prog.min_maths} or better)`;
        } else {
            let compareGrade = mathsSubj.grade;
            if (result.syllabus === 'NSC' && !isNaN(compareGrade)) {
                const nscMap = { '7':'A','6':'B','5':'C','4':'D','3':'E','2':'F','1':'G' };
                compareGrade = nscMap[compareGrade] || compareGrade;
            }
            if (!isGradeBetterOrEqual(compareGrade, prog.min_maths)) {
                meetsMaths = false;
                mathsMsg = `Mathematics grade ${mathsSubj.grade} is below required ${prog.min_maths}`;
            }
        }
    }

    const eligible = meetsOverall && meetsProgrammePoints && meetsEnglish && meetsMaths;
    const unmet = [];
    if (!meetsOverall) unmet.push(`Total points (${result.total_points}) < required ${prog.overall_pts}`);
    if (!meetsProgrammePoints) unmet.push(`Total points (${result.total_points}) < programme points requirement (${prog.programme_pts})`);
    if (!meetsEnglish) unmet.push(englishMsg || 'English requirement not met');
    if (!meetsMaths) unmet.push(mathsMsg || 'Mathematics requirement not met');

    return { eligible, unmet };
}

async function loadResults() {
    try {
        const res = await fetch('api.php?action=get_results');
        const results = await res.json();
        const container = document.getElementById('resultsList');
        if (results.length === 0) {
            container.innerHTML = '<p>No saved results yet. Go to <a href="check.php">Check Eligibility</a> and save results.</p>';
            return;
        }

        let html = '<div style="display:flex; flex-direction:column; gap:20px;">';
        for (const r of results) {
            const subjects = r.subjects; // already parsed in API
            const details = computeDetails(r);
            const statusClass = details.eligible ? 'eligible' : 'not-eligible';
            const statusText = details.eligible ? '✅ Eligible' : '❌ Not Eligible';

            html += `
                <div style="border:1px solid #e2e8f0; border-radius:24px; padding:20px; background:white;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">
                        <h3 style="color:#991b1b;">${escapeHtml(r.programme_name)}</h3>
                        <span style="background:${details.eligible ? '#e6f7e6' : '#fee'}; padding:6px 16px; border-radius:40px; font-weight:600;">${statusText}</span>
                    </div>
            `;

            // If not eligible, show detailed reasons
            if (!details.eligible && details.unmet.length > 0) {
                html += `<div style="margin-top:12px; background:#fff5f5; padding:12px; border-radius:16px; border-left:4px solid #c62828;">
                            <strong>⚠️ Why you are not eligible:</strong>
                            <ul style="margin-top:8px; margin-left:20px;">
                                ${details.unmet.map(reason => `<li>${escapeHtml(reason)}</li>`).join('')}
                            </ul>
                         </div>`;
            }

            html += `
                    <p><strong>Syllabus:</strong> ${escapeHtml(r.syllabus)}</p>
                    <p><strong>Total Points (best 6):</strong> ${r.total_points}</p>
                    <p><strong>Checked on:</strong> ${new Date(r.created_at).toLocaleString()}</p>
                    <details>
                        <summary style="cursor:pointer; color:#475569;">View subjects used</summary>
                        <ul style="margin-top:12px; margin-left:20px;">
                            ${subjects.map(s => `<li>${escapeHtml(s.name)}: ${escapeHtml(s.grade)} = ${s.points} pts</li>`).join('')}
                        </ul>
                    </details>
                    <button class="btn-outline" style="margin-top:12px;" onclick="deleteResult(${r.id})">Delete</button>
                </div>
            `;
        }
        html += '</div>';
        container.innerHTML = html;
    } catch (err) {
        console.error(err);
        document.getElementById('resultsList').innerHTML = '<p>Error loading results.</p>';
    }
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

async function deleteResult(id) {
    if (!confirm('Delete this saved result?')) return;
    try {
        const res = await fetch(`api.php?action=delete_result&id=${id}`);
        const data = await res.json();
        if (data.success) {
            loadResults();
        } else {
            alert('Delete failed.');
        }
    } catch (err) {
        alert('Error deleting.');
    }
}

loadResults();
</script>

<style>
    .eligible { background: #e6f7e6; }
    .not-eligible { background: #fee; }
    summary { font-weight: 600; }
</style>
<?php require_once 'footer.php'; ?>