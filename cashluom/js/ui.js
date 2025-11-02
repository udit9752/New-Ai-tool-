/**
 * Cashluom Debt Roadmap Tool UI Logic
 */
document.addEventListener('DOMContentLoaded', function () {
    const loanList = document.getElementById('loan-list');
    const addLoanBtn = document.getElementById('add-loan');
    const calculateBtn = document.getElementById('calculate-plan');
    const resultsContainer = document.getElementById('results-container');

    // --- Add a new loan entry row ---
    addLoanBtn.addEventListener('click', function () {
        const newLoanEntry = createLoanEntry();
        loanList.appendChild(newLoanEntry);
        updateRemoveButtons();
    });

    // --- Remove a loan entry row (using event delegation) ---
    loanList.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('btn-remove-loan')) {
            e.target.closest('.loan-entry').remove();
            updateRemoveButtons();
        }
    });

    // --- Calculate the plan ---
    calculateBtn.addEventListener('click', function () {
        const loans = [];
        const loanEntries = loanList.querySelectorAll('.loan-entry');

        loanEntries.forEach(entry => {
            const loan = {
                name: entry.querySelector('input[name="loan_name[]"]').value || 'Untitled Loan',
                principal: parseFloat(entry.querySelector('input[name="principal[]"]').value) || 0,
                apr: parseFloat(entry.querySelector('input[name="apr[]"]').value) || 0,
                emi: parseFloat(entry.querySelector('input[name="emi[]"]').value) || 0,
            };
            if (loan.principal > 0 && loan.apr >= 0 && loan.emi > 0) {
                loans.push(loan);
            }
        });

        const monthlyExtra = parseFloat(document.getElementById('monthly-extra').value) || 0;

        renderResults(loans, monthlyExtra);
    });

    /**
     * Creates a new loan entry element.
     * @returns {HTMLElement} The new loan entry element.
     */
    function createLoanEntry() {
        const div = document.createElement('div');
        div.className = 'loan-entry';
        div.innerHTML = `
            <div class="loan-inputs">
                <label>Loan Name <input type="text" name="loan_name[]" class="form-input" placeholder="e.g., Student Loan"></label>
                <label>Principal <input type="number" name="principal[]" class="form-input" placeholder="25000"></label>
                <label>APR (%) <input type="number" name="apr[]" class="form-input" placeholder="5.8"></label>
                <label>Monthly EMI <input type="number" name="emi[]" class="form-input" placeholder="400"></label>
            </div>
            <button class="btn-remove-loan" aria-label="Remove this loan">&times;</button>
        `;
        return div;
    }

    /**
     * Enables/disables the remove buttons based on the number of loan entries.
     */
    function updateRemoveButtons() {
        const removeButtons = loanList.querySelectorAll('.btn-remove-loan');
        const isSingleEntry = removeButtons.length === 1;
        removeButtons.forEach(btn => {
            btn.disabled = isSingleEntry;
        });
    }

    /**
     * Renders the summary results.
     * @param {Array} loans - Array of loan objects.
     * @param {number} monthlyExtra - The extra monthly payment.
     */
    function renderResults(loans, monthlyExtra) {
        if (loans.length === 0) {
            resultsContainer.innerHTML = '<p>Please add at least one valid loan to calculate a plan.</p>';
            return;
        }

        const totalEMI = loans.reduce((acc, loan) => acc + loan.emi, 0);

        // Basic summary for the MVP
        let html = `<h3>Calculation Summary</h3>`;
        html += `<ul>`;
        html += `<li><strong>Number of Loans:</strong> ${loans.length}</li>`;
        html += `<li><strong>Total Minimum Monthly EMI:</strong> $${totalEMI.toFixed(2)}</li>`;
        html += `<li><strong>Extra Monthly Payment:</strong> $${monthlyExtra.toFixed(2)}</li>`;
        html += `<li><strong>Total Monthly Payment:</strong> $${(totalEMI + monthlyExtra).toFixed(2)}</li>`;
        html += `</ul>`;
        html += `<p><em>Full debt avalanche payoff logic and timeline will be implemented in the next version.</em></p>`;

        // TODO: Implement the full debt avalanche payoff logic here.
        // 1. Order loans by APR (highest first).
        // 2. Pay minimum on all loans.
        // 3. Apply all extra payment + minimums of paid-off loans to the highest-APR loan.
        // 4. Recalculate month by month until all principals are zero.
        // 5. Display the full payoff schedule.

        resultsContainer.innerHTML = html;
    }

    // Initialize the state of the remove buttons on page load.
    updateRemoveButtons();
});
