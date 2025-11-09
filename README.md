# ai_code_reviewer

This project allows users to analyze and review code automatically using OpenAI’s API.
It supports both direct text input and file uploads (like .c, .py, .js, .java, etc.), returning structured JSON reviews highlighting issues, severity,line error, and suggestions.

# Features
 1-Analyze code via text or uploaded file

 2-Uses OpenAI API (gpt-3.5-turbo) for intelligent code review

 3-Returns results in clean JSON format

 4-Simple frontend with file upload & text input options

 5-Backend in PHP with separate handlers for text and file reviews

# How It Works
1️- **Text Review**

User pastes code into the textarea.

The frontend sends a POST request to review.php .

PHP sends the code to OpenAI API.

JSON response is displayed on screen.

2️- **File Review**

User uploads a source code file.

The frontend sends it to review_file.php .

File content is read and analyzed by OpenAI.

Results are displayed in formatted JSON.

# Error Handling
Missing code or file	--> "Invalid request method" <br/>
API not reachable     -->	"No response from AI service" <br/>
Invalid JSON	        --> "AI response not in JSON format" <br/>


# Frontend Preview

The web interface provides:

Textarea for direct code input

File input for uploads

Display area showing the JSON review response

## Author

**Hussein El Mazbouh**  
 Software Engineer — Lebanese University  
 [Portfolio / Contact](https://husseinelmazbouh.github.io/portfolio1/)  
