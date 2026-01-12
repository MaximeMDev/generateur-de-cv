const inputs = document.querySelectorAll(".cv-input");

inputs.forEach((input) => {
  input.addEventListener("input", () => {
    const fieldName = input.id.replace("Input", "");

    const previewElement = document.getElementById(`${fieldName}Preview`);

    if (previewElement) {
      previewElement.textContent = input.value;
    }
  });
});
