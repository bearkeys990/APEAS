<?php
$page_title = 'Home';
require_once 'header.php';
?>
<div class="step-card">
    <h2 style="font-size: 2rem; margin-bottom: 1rem;">UB Automated Programme Eligibility Application System (APEAS) 2026/2027</h2>
    <p style="font-size: 1.1rem; margin-bottom: 2rem;">Select your qualification, enter your grades, and see if you meet the official UB requirements for 2026/2027 admission.</p>
    
    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; text-align: left;">
        <h3 style="margin-bottom: 1rem;">📋 How It Works</h3>
        <ol style="margin-left: 1.2rem; line-height: 1.8;">
            <li><strong>Choose your qualification type</strong> – e.g., WASSCE, Cambridge A-Level, IB, or other recognised certificates.</li>
            <li><strong>Enter your subjects and grades</strong> – fill in the subjects you took and the grades you achieved.</li>
            <li><strong>Select your preferred programme</strong> – pick the UB degree programme you want to check eligibility for.</li>
            <li><strong>Run the eligibility check</strong> – our system will compare your grades against UB's 2026 entry requirements.</li>
            <li><strong>View your result</strong> – see whether you meet, are close to, or do not meet the requirements, with suggestions if available.</li>
        </ol>
    </div>

    <div style="background: #e7f3ff; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; text-align: left;">
        <h3 style="margin-bottom: 1rem;">💡 Important Instructions</h3>
        <ul style="margin-left: 1.2rem; line-height: 1.8;">
            <li>Ensure you enter <strong>final grades</strong> as they appear on your certificate.</li>
            <li>For WASSCE, use grades like A1, B2, B3, C4, C5, C6, D7, E8, F9.</li>
            <li>For A-Level, use A, B, C, D, E.</li>
            <li>The checker follows <strong>UB 2026/2027 official entry criteria</strong> – results are indicative, not final admission guarantees.</li>
            <li>If you have multiple qualifications (e.g., IGCSE + A-Level), check using your highest level first.</li>
        </ul>
    </div>

    <a href="check.php" class="btn btn-primary">Start Eligibility Check →</a>
</div>
<?php require_once 'footer.php'; ?>