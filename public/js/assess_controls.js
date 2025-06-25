
  document.querySelectorAll('.effectiveness-select').forEach(select => {
    select.addEventListener('change', function () {
      const rating = this.value;
      const riskId = this.getAttribute('data-risk');
      const effectivenessField = document.getElementById('effectiveness_' + riskId);

      const map = {
        "None": "0%",
        "Needs Improvement": "25%",
        "Adequate": "50%",
        "Strong": "75%",
        "Effective": "90%"
      };

      effectivenessField.value = map[rating] || '';
    });
  });
