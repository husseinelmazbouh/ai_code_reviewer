const fileInput = document.getElementById("file-input");
const textInput = document.getElementById("text-input");
const submitBtn = document.getElementById("submit-btn");
const resultBox = document.getElementById("result-box");
const reviewList = document.getElementById("review-list");

const BASE_URL =
  "http://localhost/SE-Factory/AI-generated-Code-Reviewer/backend/";

submitBtn.addEventListener("click", async function () {
  const file = fileInput.files[0];
  const codeText = textInput.value.trim();

  // Check if both provided
  if (file && codeText) {
    alert("Please provide only one input: either upload a file or enter code.");
    return;
  }

  // Check if none provided
  if (!file && !codeText) {
    alert("Please enter your code or upload a file.");
    return;
  }

  try {
    let response;

    if (file) {
      const formData = new FormData();
      formData.append("file", file);

      response = await axios.post(BASE_URL + "review_file.php", formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });

      fileInput.value = ""; // clear file input
    } else {
      const formData = new FormData();
      formData.append("code", codeText);

      response = await axios.post(BASE_URL + "review.php", formData);
      textInput.value = ""; // clear textarea
    }

    const review = response.data.response[0];

    // Validation
    if (typeof review !== "object" || review === null) {
      alert("Invalid response format");
      return;
    }

    const validSeverities = ["low", "medium", "high"];
    if (!validSeverities.includes(review.severity.toLowerCase())) {
      alert("Severity not valid");
      return;
    }

    // Display review
    reviewList.innerHTML = `
      <li><strong>File:</strong> ${review.file || "N/A"}</li>
      <li><strong>Severity:</strong> ${review.severity}</li>
      <li><strong>Issue:</strong> ${review.issue}</li>
      <li><strong>Suggestion:</strong> ${review.suggestion}</li>
      <li><strong>Line:</strong> ${review.line || "N/A"}</li>
    `;

    resultBox.classList.remove("hidden");
  } catch (error) {
    console.error("Error:", error);
    alert("An error occurred while sending the request.");
  }
});
