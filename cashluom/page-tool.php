<?php
/**
 * Template Name: Tool Page
 *
 * @package Cashluom
 */

get_header();
?>

<div class="container tool-container">

	<header class="tool-header">
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	</header>

	<div id="debt-roadmap-tool">
		<div id="loan-list">
			<div class="loan-entry">
				<div class="loan-inputs">
					<label>Loan Name <input type="text" name="loan_name[]" class="form-input" placeholder="e.g., Credit Card"></label>
					<label>Principal <input type="number" name="principal[]" class="form-input" placeholder="10000"></label>
					<label>APR (%) <input type="number" name="apr[]" class="form-input" placeholder="19.9"></label>
					<label>Monthly EMI <input type="number" name="emi[]" class="form-input" placeholder="250"></label>
				</div>
				<button class="btn-remove-loan" disabled>&times;</button>
			</div>
		</div>

		<div class="tool-actions">
			<button id="add-loan" class="btn">+ Add Another Loan</button>
		</div>

		<div class="tool-controls">
			<label for="monthly-extra">Monthly Extra Amount</label>
			<input type="number" id="monthly-extra" class="form-input" placeholder="e.g., 500">
			<button id="calculate-plan" class="btn btn-primary">Calculate Plan</button>
		</div>

		<div id="results-container" class="tool-results">
			<!-- Results will be rendered here by ui.js -->
		</div>
	</div>

</div>

<?php
get_footer();
