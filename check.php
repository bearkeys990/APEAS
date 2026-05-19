<?php
$page_title = 'Check Eligibility';
require_once 'header.php';
?>

<style>
    .btn, .btn-primary, .btn-outline {
        display: block;
        width: 100%;
        text-align: center;
        margin-bottom: 12px;
        box-sizing: border-box;
    }
    .button-group { display: block; margin-top: 20px; }
    .btn:last-child, .btn-primary:last-child, .btn-outline:last-child { margin-bottom: 0; }
    button.btn-outline { width: 100%; }
    .grade-row { flex-wrap: wrap; }
    .grade-row select, .grade-row input { flex: 1 1 auto; }
    .locked-subject { background: #f1f5f9; border: 1px solid #cbd5e1; }
    .subject-select { flex: 2; padding: 10px; border-radius: 20px; border: 1px solid #ccc; min-width: 120px; }
    .free-subject-input { flex: 2; padding: 10px; border-radius: 20px; border: 1px solid #ccc; min-width: 120px; }
</style>

<div id="step1" class="step-card">
    <h2>Step 1: Choose Your Syllabus (Qualification)</h2>
    <label style="font-weight:600;">Main Category</label>
    <select id="mainCategory" class="syllabus-select" style="width:100%; padding:12px; border-radius:30px; margin-bottom:16px;">
        <option value="">-- Select Main Category --</option>
        <option value="GCE">GCE (A-Level/HSC, AS, COSC)</option>
        <option value="GCSE">GCSE (HIGCSE, IGCSE, BGCSE)</option>
        <option value="NSC">National Senior Certificate (NSC, HG, SG)</option>
        <option value="IB">IB (Higher Level, Standard Level)</option>
    </select>
    <label style="font-weight:600;">Specific Syllabus</label>
    <select id="subSyllabus" class="syllabus-select" style="width:100%; padding:12px; border-radius:30px;">
        <option value="">-- First select a main category --</option>
    </select>
    <div class="button-group" style="margin-top:20px;">
        <button class="btn btn-primary" onclick="goToNextAfterSyllabus()">Next →</button>
    </div>
</div>

<div id="step2" style="display:none;" class="step-card">
    <h2>Step 2: Choose Faculty</h2>
    <select id="faculty" class="faculty-select" style="width:100%; padding:12px; border-radius:30px;">
        <option value="">-- Select Faculty --</option>
    </select>
    <div class="button-group">
        <button class="btn btn-outline" onclick="backToStep1()">← Back</button>
        <button class="btn btn-primary" onclick="goToProgramme()">Next →</button>
    </div>
</div>

<div id="step3" style="display:none;" class="step-card">
    <h2>Step 3: Choose Programme</h2>
    <select id="programme" class="programme-select" style="width:100%; padding:12px; border-radius:30px;">
        <option value="">-- Select Programme --</option>
    </select>
    <div id="prog-requirements" class="prog-detail-box" style="margin-top:20px;"></div>
    <div class="button-group">
        <button class="btn btn-outline" onclick="backToStep2()">← Back</button>
        <button class="btn btn-primary" onclick="goToGrades()">Enter Grades →</button>
    </div>
</div>

<div id="step4" style="display:none;" class="step-card">
    <h2>Step 4: Enter Your Grades</h2>
    <div id="selectedProgInfo" class="prog-detail-box"></div>
    <div id="gradeGrid" class="grade-grid" style="display:flex; flex-direction:column; gap:15px;"></div>
    <div class="button-group">
        <button class="btn btn-outline" onclick="backToStepBeforeGrades()">← Back</button>
        <button class="btn btn-primary" onclick="calculateEligibility()">Check Eligibility →</button>
    </div>
</div>

<div id="step5" style="display:none;" class="step-card">
    <h2>Step 5: Eligibility Result</h2>
    <div id="resultArea"></div>
    <div class="button-group">
        <button class="btn btn-outline" onclick="resetChecker()">Check Another Programme</button>
        <a href="results.php" class="btn btn-outline" style="text-align:center; text-decoration:none;">View My Results</a>
    </div>
</div>

<script>
// ========== POINTS ==========
const POINTS = {
    'A-Level': { 'A':12, 'B':11, 'C':10, 'D':9, 'E':8, 'O/S':6, 'U':0 },
    'AS': { 'A':10, 'B':9, 'C':8, 'D':7, 'E':6, 'U':0 },
    'COSC': { 'A':8, 'B':7, 'C':6, 'D':5, 'E':4, 'F':0 },
    'HIGCSE': { '1':10, '2':9, '3':8, '4':6, 'U':0 },
    'IGCSE': { 'A*':8, 'A':8, 'B':7, 'C':6, 'D':5, 'E':4, 'U':0 },
    'BGCSE': { 'A*':8, 'A':8, 'B':7, 'C':6, 'D':5, 'E':4, 'U':0 },
    'NSC': { '7':10, '6':9, '5':8, '4':7, '3':6, '2':5, '1':0 },
    'HG': { 'A':8, 'B':7, 'C':6, 'D':5, 'E':4, 'F':0, 'U':0 },
    'SG': { 'A':7, 'B':6, 'C':5, 'D':4, 'E':3, 'F':0, 'U':0 },
    'IB HL': { '7':12, '6':11, '5':10, '4':9, '3':8, '2':7, '1':0 },
    'IB SL': { '7':10, '6':9, '5':8, '4':7, '3':6, '2':5, '1':0 }
};

const SYLLABUS_GROUPS = {
    'GCE': [
        { display: 'A-Level / HSC', key: 'A-Level' },
        { display: 'AS', key: 'AS' },
        { display: 'COSC', key: 'COSC' }
    ],
    'GCSE': [
        { display: 'HIGCSE', key: 'HIGCSE' },
        { display: 'IGCSE', key: 'IGCSE' },
        { display: 'BGCSE', key: 'BGCSE' }
    ],
    'NSC': [
        { display: 'NSC (National Senior Certificate)', key: 'NSC' },
        { display: 'HG (Higher Grade)', key: 'HG' },
        { display: 'SG (Standard Grade)', key: 'SG' }
    ],
    'IB': [
        { display: 'IB Higher Level (HL)', key: 'IB HL' },
        { display: 'IB Standard Level (SL)', key: 'IB SL' }
    ]
};

const SUBJECTS = [
    "English", "Mathematics", "Biology", "Chemistry", "Physics", 
    "Accounting", "Economics", "Business Studies", "History", 
    "Geography", "Computer Science", "Setswana", "French", 
    "Art", "Agriculture", "Religious Studies", "Sociology",
    "Combined Science", "Design & Technology", "Physical Education",
    "Literature in English", "Additional Mathematics"
];

let selectedSyllabus = null;
let faculties = [];
let programmes = [];
let selectedFaculty = null;
let selectedProgramme = null;
let directProgrammeMode = false;
let preselectedProgrammeId = null;
let lastResultData = null;

function getRequiredSubjects(prog) {
    const required = [];
    if (prog.min_english && prog.min_english.trim() !== '') required.push('English');
    if (prog.min_maths && prog.min_maths.trim() !== '') required.push('Mathematics');
    return required;
}

function saveState() {
    const state = {
        step: getCurrentStep(),
        selectedSyllabus,
        selectedFaculty,
        selectedProgramme: selectedProgramme ? {
            id: selectedProgramme.id,
            name: selectedProgramme.name,
            overall_pts: selectedProgramme.overall_pts,
            programme_pts: selectedProgramme.programme_pts,
            min_english: selectedProgramme.min_english,
            min_maths: selectedProgramme.min_maths,
            fac_id: selectedProgramme.fac_id,
            fac_code: selectedProgramme.fac_code,
            fac_name: selectedProgramme.fac_name
        } : null,
        directProgrammeMode,
        mainCategory: document.getElementById('mainCategory').value,
        subSyllabus: document.getElementById('subSyllabus').value,
        facultyValue: document.getElementById('faculty').value,
        programmeValue: document.getElementById('programme').value,
        selectedProgInfoHTML: document.getElementById('selectedProgInfo').innerHTML
    };
    sessionStorage.setItem('eligibilityState', JSON.stringify(state));
}

function restoreState() {
    const saved = sessionStorage.getItem('eligibilityState');
    if (!saved) return false;
    const state = JSON.parse(saved);
    if (state.step) {
        if (state.mainCategory) document.getElementById('mainCategory').value = state.mainCategory;
        if (state.subSyllabus) {
            document.getElementById('mainCategory').dispatchEvent(new Event('change'));
            setTimeout(() => {
                document.getElementById('subSyllabus').value = state.subSyllabus;
            }, 50);
        }
        selectedSyllabus = state.selectedSyllabus;
        selectedFaculty = state.selectedFaculty;
        if (state.selectedProgramme) selectedProgramme = state.selectedProgramme;
        directProgrammeMode = state.directProgrammeMode;
        if (state.facultyValue) document.getElementById('faculty').value = state.facultyValue;
        if (state.programmeValue) document.getElementById('programme').value = state.programmeValue;
        if (state.selectedProgInfoHTML) document.getElementById('selectedProgInfo').innerHTML = state.selectedProgInfoHTML;
        showStep(state.step);
        if (state.step === 4 && selectedProgramme) {
            buildGradeGrid();
        }
        return true;
    }
    return false;
}

function getCurrentStep() {
    if (document.getElementById('step1').style.display !== 'none') return 1;
    if (document.getElementById('step2').style.display !== 'none') return 2;
    if (document.getElementById('step3').style.display !== 'none') return 3;
    if (document.getElementById('step4').style.display !== 'none') return 4;
    if (document.getElementById('step5').style.display !== 'none') return 5;
    return 1;
}

function showStep(step) {
    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step3').style.display = 'none';
    document.getElementById('step4').style.display = 'none';
    document.getElementById('step5').style.display = 'none';
    if (step === 1) document.getElementById('step1').style.display = 'block';
    else if (step === 2) document.getElementById('step2').style.display = 'block';
    else if (step === 3) document.getElementById('step3').style.display = 'block';
    else if (step === 4) document.getElementById('step4').style.display = 'block';
    else if (step === 5) document.getElementById('step5').style.display = 'block';
    saveState();
}

document.getElementById('mainCategory').addEventListener('change', function() {
    const mainCat = this.value;
    const subSelect = document.getElementById('subSyllabus');
    subSelect.innerHTML = '<option value="">-- Select specific syllabus --</option>';
    if (mainCat && SYLLABUS_GROUPS[mainCat]) {
        SYLLABUS_GROUPS[mainCat].forEach(sub => {
            const option = document.createElement('option');
            option.value = sub.key;
            option.textContent = sub.display;
            subSelect.appendChild(option);
        });
    }
    saveState();
});

window.addEventListener('DOMContentLoaded', () => {
    if (!restoreState()) {
        const urlParams = new URLSearchParams(window.location.search);
        const progId = urlParams.get('prog_id');
        if (progId) {
            preselectedProgrammeId = progId;
            fetch(`api.php?action=get_programme&id=${progId}`)
                .then(res => res.json())
                .then(prog => {
                    selectedProgramme = prog;
                    selectedFaculty = prog.fac_id;
                    directProgrammeMode = true;
                    saveState();
                })
                .catch(err => console.error(err));
        }
    }
});

function goToNextAfterSyllabus() {
    const subSelect = document.getElementById('subSyllabus');
    if (!subSelect.value) {
        alert('Please select your specific syllabus/qualification.');
        return;
    }
    selectedSyllabus = subSelect.value;
    if (directProgrammeMode && selectedProgramme) {
        buildGradeGrid();
        displaySelectedProgrammeInfo();
        showStep(4);
    } else {
        fetch('api.php?action=get_faculties')
            .then(res => res.json())
            .then(data => {
                faculties = data;
                const facultySelect = document.getElementById('faculty');
                facultySelect.innerHTML = '<option value="">-- Select Faculty --</option>';
                faculties.forEach(f => {
                    facultySelect.innerHTML += `<option value="${f.id}">${f.name}</option>`;
                });
                showStep(2);
            })
            .catch(err => {
                console.error(err);
                alert('Error loading faculties.');
            });
    }
    saveState();
}

function goToProgramme() {
    const facultySelect = document.getElementById('faculty');
    if (!facultySelect.value) {
        alert('Please select a faculty.');
        return;
    }
    selectedFaculty = facultySelect.value;
    fetch(`api.php?action=get_programmes&faculty_id=${selectedFaculty}`)
        .then(res => res.json())
        .then(data => {
            programmes = data;
            const progSelect = document.getElementById('programme');
            progSelect.innerHTML = '<option value="">-- Select Programme --</option>';
            programmes.forEach(p => {
                progSelect.innerHTML += `<option value="${p.id}">${p.name}</option>`;
            });
            showStep(3);
        })
        .catch(err => {
            console.error(err);
            alert('Error loading programmes.');
        });
    saveState();
}

document.getElementById('programme')?.addEventListener('change', function() {
    const progId = this.value;
    if (!progId) {
        document.getElementById('prog-requirements').innerHTML = '';
        return;
    }
    const programme = programmes.find(p => p.id == progId);
    if (programme) {
        if (!programme.overall_pts) {
            alert("⚠️ This programme does not have direct entry requirements. You may still check your eligibility informally, but meeting the requirements does not guarantee admission.");
        }
        displayProgrammeRequirements(programme, document.getElementById('prog-requirements'));
    }
    saveState();
});

function displayProgrammeRequirements(programme, container) {
    let html = `<h3>${programme.name}</h3>`;
    html += `<p><strong>Overall Points Required:</strong> ${programme.overall_pts ?? 'Not specified'} (best 6 subjects)</p>`;
    if (programme.programme_pts) html += `<p><strong>Programme Points Required:</strong> ${programme.programme_pts}</p>`;
    if (programme.min_english) html += `<p><strong>English:</strong> Grade ${programme.min_english} or better</p>`;
    if (programme.min_maths) html += `<p><strong>Mathematics:</strong> Grade ${programme.min_maths} or better</p>`;
    if (!programme.overall_pts) html += `<p class="note" style="color:#d97706;">ℹ️ No fixed point requirement – this programme reviews applicants holistically.</p>`;
    html += `<p class="note">⚠️ Meeting minimum requirements does not guarantee admission.</p>`;
    container.innerHTML = html;
}

function goToGrades() {
    const progSelect = document.getElementById('programme');
    if (!progSelect.value) {
        alert('Please select a programme.');
        return;
    }
    selectedProgramme = programmes.find(p => p.id == progSelect.value);
    if (!selectedProgramme) {
        alert('Programme data not found.');
        return;
    }
    displaySelectedProgrammeInfo();
    buildGradeGrid();
    showStep(4);
    saveState();
}

function displaySelectedProgrammeInfo() {
    if (!selectedProgramme) return;
    let infoHtml = `<h3>${selectedProgramme.name}</h3>`;
    infoHtml += `<p><strong>Syllabus:</strong> ${selectedSyllabus}</p>`;
    infoHtml += `<p><strong>Overall Points Required:</strong> ${selectedProgramme.overall_pts ?? 'Not specified'}</p>`;
    if (selectedProgramme.programme_pts) infoHtml += `<p><strong>Programme Points Required:</strong> ${selectedProgramme.programme_pts}</p>`;
    document.getElementById('selectedProgInfo').innerHTML = infoHtml;
}

function getGradeOptions() {
    const pointsMap = POINTS[selectedSyllabus];
    if (!pointsMap) return [];
    let grades = Object.keys(pointsMap);
    if (selectedSyllabus === 'NSC' || selectedSyllabus === 'IB HL' || selectedSyllabus === 'IB SL') {
        grades.sort((a,b) => parseInt(b) - parseInt(a));
    } else if (selectedSyllabus === 'HIGCSE') {
        grades.sort((a,b) => parseInt(a) - parseInt(b));
    } else {
        const order = ['A*','A','B','C','D','E','O/S','F','U'];
        grades.sort((a,b) => order.indexOf(a) - order.indexOf(b));
    }
    if (selectedSyllabus === 'NSC') {
        const letterMap = { '7':'A', '6':'B', '5':'C', '4':'D', '3':'E', '2':'F', '1':'G' };
        const desc = { '7':'Outstanding','6':'Meritorious','5':'Substantial','4':'Moderate','3':'Adequate','2':'Elementary','1':'Not achieved' };
        return grades.map(g => ({ value: g, label: `${g} – ${letterMap[g]} (${desc[g]})` }));
    }
    return grades.map(g => ({ value: g, label: g }));
}

// Required row (locked)
function createRequiredSubjectRow(subjectName) {
    const rowDiv = document.createElement('div');
    rowDiv.className = 'gi grade-row locked-subject';
    rowDiv.style.cssText = 'display:flex; gap:15px; align-items:center; background:#f1f5f9; padding:12px; border-radius:20px; border:1px solid #cbd5e1; flex-wrap:wrap;';
    
    const subjectSpan = document.createElement('span');
    subjectSpan.style.cssText = 'flex:2; font-weight:600; padding:10px; background:#e2e8f0; border-radius:20px;';
    subjectSpan.textContent = subjectName;
    
    const gradeSelect = document.createElement('select');
    gradeSelect.style.cssText = 'flex:1; padding:10px; border-radius:20px; border:1px solid #ccc; min-width:100px;';
    gradeSelect.innerHTML = '<option value="">-- Grade --</option>';
    const gradeOptions = getGradeOptions();
    gradeOptions.forEach(opt => {
        const optionEl = document.createElement('option');
        optionEl.value = opt.value;
        optionEl.textContent = opt.label;
        gradeSelect.appendChild(optionEl);
    });
    
    rowDiv.appendChild(subjectSpan);
    rowDiv.appendChild(gradeSelect);
    return rowDiv;
}

// Original optional row with subject dropdown (same as before)
function createOptionalRowWithDropdown(excludedSubjects = []) {
    const rowDiv = document.createElement('div');
    rowDiv.className = 'gi grade-row';
    rowDiv.style.cssText = 'display:flex; gap:15px; align-items:center; background:#f9f9ff; padding:12px; border-radius:20px; border:1px solid #e2e8f0; flex-wrap:wrap;';
    
    const subjectSelect = document.createElement('select');
    subjectSelect.className = 'subject-select';
    subjectSelect.style.cssText = 'flex:2; padding:10px; border-radius:20px; border:1px solid #ccc; min-width:120px;';
    let options = '<option value="">-- Select Subject --</option>';
    SUBJECTS.forEach(sub => {
        if (!excludedSubjects.includes(sub)) {
            options += `<option value="${sub}">${sub}</option>`;
        }
    });
    subjectSelect.innerHTML = options;
    
    const gradeSelect = document.createElement('select');
    gradeSelect.style.cssText = 'flex:1; padding:10px; border-radius:20px; border:1px solid #ccc; min-width:100px;';
    gradeSelect.innerHTML = '<option value="">-- Grade --</option>';
    const gradeOptions = getGradeOptions();
    gradeOptions.forEach(opt => {
        const optionEl = document.createElement('option');
        optionEl.value = opt.value;
        optionEl.textContent = opt.label;
        gradeSelect.appendChild(optionEl);
    });
    
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn-outline';
    removeBtn.textContent = '✖';
    removeBtn.style.cssText = 'padding:5px 12px; cursor:pointer;';
    removeBtn.onclick = () => rowDiv.remove();
    
    rowDiv.appendChild(subjectSelect);
    rowDiv.appendChild(gradeSelect);
    rowDiv.appendChild(removeBtn);
    return rowDiv;
}

// New row with free-text input (for "+ Add Subject" button)
function createFreeTextRow() {
    const rowDiv = document.createElement('div');
    rowDiv.className = 'gi grade-row';
    rowDiv.style.cssText = 'display:flex; gap:15px; align-items:center; background:#f9f9ff; padding:12px; border-radius:20px; border:1px solid #e2e8f0; flex-wrap:wrap;';
    
    // Free-text input with datalist
    const subjectInput = document.createElement('input');
    subjectInput.type = 'text';
    subjectInput.placeholder = 'Type subject name (e.g., Combined Science)';
    subjectInput.style.cssText = 'flex:2; padding:10px; border-radius:20px; border:1px solid #ccc; min-width:120px;';
    subjectInput.setAttribute('list', 'customSubjectsList');
    
    // Datalist for common subjects
    let datalist = document.getElementById('customSubjectsList');
    if (!datalist) {
        datalist = document.createElement('datalist');
        datalist.id = 'customSubjectsList';
        document.body.appendChild(datalist);
        SUBJECTS.forEach(sub => {
            const option = document.createElement('option');
            option.value = sub;
            datalist.appendChild(option);
        });
    }
    
    const gradeSelect = document.createElement('select');
    gradeSelect.style.cssText = 'flex:1; padding:10px; border-radius:20px; border:1px solid #ccc; min-width:100px;';
    gradeSelect.innerHTML = '<option value="">-- Grade --</option>';
    const gradeOptions = getGradeOptions();
    gradeOptions.forEach(opt => {
        const optionEl = document.createElement('option');
        optionEl.value = opt.value;
        optionEl.textContent = opt.label;
        gradeSelect.appendChild(optionEl);
    });
    
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn-outline';
    removeBtn.textContent = '✖';
    removeBtn.style.cssText = 'padding:5px 12px; cursor:pointer;';
    removeBtn.onclick = () => rowDiv.remove();
    
    rowDiv.appendChild(subjectInput);
    rowDiv.appendChild(gradeSelect);
    rowDiv.appendChild(removeBtn);
    return rowDiv;
}

function buildGradeGrid() {
    const container = document.getElementById('gradeGrid');
    container.innerHTML = '';
    
    if (!selectedProgramme) return;
    const required = getRequiredSubjects(selectedProgramme);
    
    // Add required rows (locked)
    required.forEach(sub => {
        container.appendChild(createRequiredSubjectRow(sub));
    });
    
    // Add 3 optional rows with dropdown (original behavior)
    for (let i = 0; i < 3; i++) {
        container.appendChild(createOptionalRowWithDropdown(required));
    }
    
    // Add button that creates free-text rows
    const addBtn = document.createElement('button');
    addBtn.type = 'button';
    addBtn.className = 'btn btn-outline';
    addBtn.innerText = '+ Add Subject (type custom name)';
    addBtn.style.marginTop = '10px';
    addBtn.onclick = () => {
        container.insertBefore(createFreeTextRow(), addBtn);
    };
    container.appendChild(addBtn);
    saveState();
}

// Updated eligibility calculation: handles both select and input fields
function calculateEligibility() {
    if (!selectedProgramme) {
        alert('No programme selected. Please restart the process.');
        return;
    }
    const rows = document.querySelectorAll('#gradeGrid .grade-row');
    let subjects = [];
    for (let row of rows) {
        let subjectName = '';
        let grade = '';
        // Find subject element: either select (for dropdown rows) or input (for free-text rows)
        const subjectSelect = row.querySelector('select.subject-select');
        const subjectInput = row.querySelector('input[list]');
        const gradeSelect = row.querySelector('select:not(.subject-select)');
        
        if (subjectSelect) {
            subjectName = subjectSelect.value;
        } else if (subjectInput) {
            subjectName = subjectInput.value.trim();
        } else {
            // Required rows have a span
            const subjectSpan = row.querySelector('span');
            if (subjectSpan) subjectName = subjectSpan.textContent.trim();
        }
        
        if (gradeSelect) grade = gradeSelect.value;
        
        if (subjectName === '' || grade === '') continue;
        
        const pointsMap = POINTS[selectedSyllabus];
        let points = pointsMap[grade] || 0;
        let gradeForComparison = grade;
        if (selectedSyllabus === 'NSC') {
            const nscLetterMap = { '7':'A', '6':'B', '5':'C', '4':'D', '3':'E', '2':'F', '1':'G' };
            gradeForComparison = nscLetterMap[grade] || grade;
        }
        subjects.push({ name: subjectName, grade: grade, gradeLetter: gradeForComparison, points: points });
    }
    
    if (subjects.length < 6) {
        alert(`Please enter at least 6 subjects (you have ${subjects.length}). Use "Add Subject" button.`);
        return;
    }
    
    subjects.sort((a,b) => b.points - a.points);
    const best6 = subjects.slice(0,6);
    const totalPoints = best6.reduce((sum,s) => sum + s.points, 0);
    
    function isGradeBetterOrEqual(actualGradeLetter, requiredGrade) {
        const gradeOrder = ['A*','A','B','C','D','E','O/S','F','U','G'];
        const actualIdx = gradeOrder.indexOf(actualGradeLetter.toUpperCase());
        const requiredIdx = gradeOrder.indexOf(requiredGrade.toUpperCase());
        if (actualIdx === -1) return false;
        return actualIdx <= requiredIdx;
    }
    
    let englishOk = true, englishMsg = "";
    if (selectedProgramme.min_english) {
        const englishSubj = subjects.find(s => s.name.toLowerCase() === 'english');
        if (!englishSubj) {
            englishOk = false;
            englishMsg = `Missing English subject. Required: grade ${selectedProgramme.min_english} or better.`;
        } else {
            const actualGrade = englishSubj.gradeLetter;
            if (!isGradeBetterOrEqual(actualGrade, selectedProgramme.min_english)) {
                englishOk = false;
                englishMsg = `English grade ${englishSubj.grade} (${actualGrade}) is below required ${selectedProgramme.min_english}.`;
            }
        }
    }
    
    let mathsOk = true, mathsMsg = "";
    if (selectedProgramme.min_maths) {
        const mathsSubj = subjects.find(s => s.name.toLowerCase() === 'mathematics');
        if (!mathsSubj) {
            mathsOk = false;
            mathsMsg = `Missing Mathematics subject. Required: grade ${selectedProgramme.min_maths}.`;
        } else {
            const actualGrade = mathsSubj.gradeLetter;
            if (!isGradeBetterOrEqual(actualGrade, selectedProgramme.min_maths)) {
                mathsOk = false;
                mathsMsg = `Maths grade ${mathsSubj.grade} (${actualGrade}) is below required ${selectedProgramme.min_maths}.`;
            }
        }
    }
    
    let overallOk = true;
    if (selectedProgramme.overall_pts && totalPoints < selectedProgramme.overall_pts) overallOk = false;
    
    let progPointsOk = true, progPointsMsg = "";
    if (selectedProgramme.programme_pts && totalPoints < selectedProgramme.programme_pts) {
        progPointsOk = false;
        progPointsMsg = `Your total points (${totalPoints}) below programme points requirement (${selectedProgramme.programme_pts}).`;
    }
    
    const eligible = overallOk && englishOk && mathsOk && progPointsOk;
    
    let resultHtml = `<div style="padding:20px; border-radius:24px; ${eligible ? 'background:#e6f7e6; border-left:6px solid #2e7d32;' : 'background:#fee; border-left:6px solid #c62828;'}">`;
    resultHtml += `<h3>${eligible ? '✅ You are ELIGIBLE to apply' : '❌ You do NOT meet the minimum requirements'}</h3>`;
    resultHtml += `<p><strong>Programme:</strong> ${selectedProgramme.name}</p>`;
    resultHtml += `<p><strong>Your total points (best 6):</strong> ${totalPoints} | Required overall: ${selectedProgramme.overall_pts ?? 'Not specified'}</p>`;
    if (selectedProgramme.programme_pts) {
        resultHtml += `<p><strong>Programme points:</strong> ${progPointsOk ? '✔️ Met' : '❌ Not met'} ${progPointsMsg ? '('+progPointsMsg+')' : ''}</p>`;
    }
    resultHtml += `<p><strong>English requirement:</strong> ${englishOk ? '✔️ Met' : '❌ ' + englishMsg}</p>`;
    if (selectedProgramme.min_maths) {
        resultHtml += `<p><strong>Mathematics requirement:</strong> ${mathsOk ? '✔️ Met' : '❌ ' + mathsMsg}</p>`;
    }
    resultHtml += `<p><strong>Subjects used for points (best 6):</strong><br>${best6.map(s => `${s.name}: ${s.grade} = ${s.points} pts`).join('<br>')}</p>`;
    resultHtml += `<p class="note" style="font-size:0.85rem; margin-top:16px;">⚠️ Meeting minimum requirements does not guarantee admission – final selection depends on space and competition.</p>`;
    resultHtml += `</div>`;
    
    document.getElementById('resultArea').innerHTML = resultHtml;
    showStep(5);
    
    lastResultData = {
        programme_id: selectedProgramme.id,
        programme_name: selectedProgramme.name,
        syllabus: selectedSyllabus,
        total_points: totalPoints,
        eligible: eligible,
        subjects: best6.map(s => ({ name: s.name, grade: s.grade, points: s.points }))
    };
    
    autoSaveResult();
    saveState();
}

function autoSaveResult() {
    if (!lastResultData) return;
    fetch('api.php?action=save_result', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(lastResultData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            console.log('Result automatically saved.');
        } else {
            console.warn('Auto-save failed.');
        }
    })
    .catch(err => console.error('Auto-save error:', err));
}

function backToStep1() {
    showStep(1);
    selectedSyllabus = null;
    if (!directProgrammeMode) {
        selectedFaculty = null;
        selectedProgramme = null;
    }
    saveState();
}

function backToStep2() {
    if (directProgrammeMode) {
        showStep(1);
    } else {
        showStep(2);
    }
    saveState();
}

function backToStepBeforeGrades() {
    if (directProgrammeMode) {
        showStep(1);
    } else {
        showStep(3);
    }
    saveState();
}

function resetChecker() {
    sessionStorage.removeItem('eligibilityState');
    showStep(1);
    selectedSyllabus = null;
    selectedFaculty = null;
    selectedProgramme = null;
    directProgrammeMode = false;
    preselectedProgrammeId = null;
    lastResultData = null;
    document.getElementById('mainCategory').value = '';
    document.getElementById('subSyllabus').innerHTML = '<option value="">-- First select a main category --</option>';
    document.getElementById('faculty').innerHTML = '<option value="">-- Select Faculty --</option>';
    document.getElementById('programme').innerHTML = '<option value="">-- Select Programme --</option>';
    document.getElementById('prog-requirements').innerHTML = '';
    document.getElementById('gradeGrid').innerHTML = '';
    document.getElementById('selectedProgInfo').innerHTML = '';
}
</script>

<?php require_once 'footer.php'; ?>