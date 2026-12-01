# Workshop 3: REST API and Postman Test Plan

Repository: https://github.com/syleshmndl004/6CS056-Workshop  
Branch: `Workshop3`  
Base URL: `http://127.0.0.1:8000`

## Run the application

From the project directory:

```bash
php artisan serve
```

The API routes are available under `/api`. This workshop's endpoints are public and do not require a bearer token.

## Postman setup

Create a Postman environment variable named `base_url` with the value `http://127.0.0.1:8000`.

For JSON requests, set these headers:

```text
Accept: application/json
Content-Type: application/json
```

The resource endpoints return a JSON object under the top-level `data` key. Validation failures return HTTP `422` with an `errors` object. A successful delete returns HTTP `204` with no response body.

## Student API test cases

Run these requests in order where a test needs an ID returned by an earlier request.

### 1. List students

- Method: `GET`
- URL: `{{base_url}}/api/students`
- Expected: `200 OK`
- Check: JSON contains a `data` array. Each student has `id`, `name`, `email`, `phone`, `address`, `date_of_birth`, and `age`.

### 2. Create a student

- Method: `POST`
- URL: `{{base_url}}/api/students`
- Body → raw → JSON:

```json
{
  "name": "Postman Student",
  "email": "postman.student@example.com",
  "phone": "07123456789",
  "address": "12 Campus Road",
  "date_of_birth": "2001-04-10"
}
```

- Expected: `201 Created`
- Check: response has `data.name`, `data.email`, `data.date_of_birth` (`2001-04-10`), and a generated `data.id`. Save that ID as `student_id` for later requests.

### 3. Read the created student

- Method: `GET`
- URL: `{{base_url}}/api/students/{{student_id}}`
- Expected: `200 OK`
- Check: response `data.id` matches `student_id`, and the returned fields match the student you created.

### 4. Update the student, keeping the same email

- Method: `PUT`
- URL: `{{base_url}}/api/students/{{student_id}}`
- Body → raw → JSON:

```json
{
  "name": "Updated Postman Student",
  "email": "postman.student@example.com",
  "phone": "07987654321",
  "address": "Updated Campus Road",
  "date_of_birth": "2001-04-10"
}
```

- Expected: `200 OK`
- Check: response has the updated name and phone. Keeping this student's existing email must be accepted.

### 5. Reject a duplicate email on update

- First create another student with a different email using test 2; save its ID as `other_student_id`.
- Method: `PUT`
- URL: `{{base_url}}/api/students/{{other_student_id}}`
- Body: use that student's complete update body, but set `email` to `postman.student@example.com`.
- Expected: `422 Unprocessable Content`
- Check: `errors.email` is present and the other student's saved email remains unchanged.

### 6. Reject invalid student input

- Method: `POST`
- URL: `{{base_url}}/api/students`
- Body → raw → JSON:

```json
{
  "name": "",
  "email": "not-an-email",
  "phone": ""
}
```

- Expected: `422 Unprocessable Content`
- Check: `errors` includes `name`, `email`, and `phone`; no student is created.

### 7. Delete the created student

- Method: `DELETE`
- URL: `{{base_url}}/api/students/{{student_id}}`
- Expected: `204 No Content`
- Check: response body is empty.

### 8. Request a missing student

- Method: `GET`
- URL: `{{base_url}}/api/students/999999`
- Expected: `404 Not Found`

## Course API test cases

### 1. List courses

- Method: `GET`
- URL: `{{base_url}}/api/courses`
- Expected: `200 OK`
- Check: JSON contains a `data` array. Each course has `id`, `name`, `description`, `duration`, `fee`, `difficulty`, and `is_active`.

### 2. Create a course

- Method: `POST`
- URL: `{{base_url}}/api/courses`
- Body → raw → JSON:

```json
{
  "name": "Postman API Course",
  "description": "A course created from Postman.",
  "duration": 8,
  "fee": 499.50,
  "difficulty": "Easy",
  "is_active": true
}
```

- Expected: `201 Created`
- Check: response has the submitted values under `data`, with `fee` formatted to two decimal places. Save `data.id` as `course_id`.

### 3. Read the created course

- Method: `GET`
- URL: `{{base_url}}/api/courses/{{course_id}}`
- Expected: `200 OK`
- Check: response `data.id` matches `course_id` and the course fields are correct.

### 4. Update the course

- Method: `PUT`
- URL: `{{base_url}}/api/courses/{{course_id}}`
- Body → raw → JSON:

```json
{
  "name": "Updated Postman API Course",
  "description": "Updated course description.",
  "duration": 12,
  "fee": 899.99,
  "difficulty": "Hard",
  "is_active": false
}
```

- Expected: `200 OK`
- Check: response has the updated values, including `data.is_active: false`.

### 5. Reject invalid course input

- Method: `POST`
- URL: `{{base_url}}/api/courses`
- Body → raw → JSON:

```json
{
  "name": "Invalid Course",
  "duration": 0,
  "fee": -5,
  "difficulty": "Expert",
  "is_active": "not-a-boolean"
}
```

- Expected: `422 Unprocessable Content`
- Check: `errors` includes `duration`, `fee`, `difficulty`, and `is_active`; no course is created.

### 6. Delete the created course

- Method: `DELETE`
- URL: `{{base_url}}/api/courses/{{course_id}}`
- Expected: `204 No Content`
- Check: response body is empty.

### 7. Request a missing course

- Method: `GET`
- URL: `{{base_url}}/api/courses/999999`
- Expected: `404 Not Found`

## Endpoint summary

| Method | Student endpoint | Course endpoint | Expected success |
|---|---|---|---|
| GET | `/api/students` | `/api/courses` | `200` |
| POST | `/api/students` | `/api/courses` | `201` |
| GET | `/api/students/{student}` | `/api/courses/{course}` | `200` |
| PUT or PATCH | `/api/students/{student}` | `/api/courses/{course}` | `200` |
| DELETE | `/api/students/{student}` | `/api/courses/{course}` | `204` |

## Automated verification performed

Run the API feature tests with:

```bash
php artisan test tests/Feature/Api
```

Capture Postman screenshots of the successful and validation-error requests above separately if they are required for submission.
