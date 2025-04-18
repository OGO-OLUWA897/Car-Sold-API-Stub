# 🚗 Car Sold API Stub

A lightweight API stub for simulating vehicle sale data. Useful for development, integration testing, or mocking external services in automotive platforms.

## 📦 Project Overview

This stub mimics the behavior of a real-world car sales API by serving static or pseudo-random data related to vehicle sales. It is ideal for frontend teams or other services that need to interact with a backend before the actual API is available.

## 🛠 Features

- Simple RESTful endpoints for car sales data
- Configurable static or dynamic responses
- Lightweight and fast to spin up
- Great for mocking during testing or prototyping

## 🚀 Getting Started

### Prerequisites

- [Node.js](https://nodejs.org/) or [Python 3](https://www.python.org/) (depending on the implementation)
- [Docker](https://www.docker.com/) (optional)

### Installation

Clone the repo:

```bash
git clone https://github.com/your-username/car-sold-api-stub.git
cd car-sold-api-stub
```

Install dependencies (if required):

```bash
npm install       # For Node.js
# or
pip install -r requirements.txt  # For Python
```

### Running the Stub

```bash
npm start         # For Node.js
# or
python app.py     # For Python
```

You can also run it with Docker:

```bash
docker build -t car-sold-api-stub .
docker run -p 3000:3000 car-sold-api-stub
```

## 📘 API Endpoints

| Method | Endpoint             | Description                  |
|--------|----------------------|------------------------------|
| GET    | `/cars`              | List all sold cars           |
| GET    | `/cars/:id`          | Get details of a specific car |
| POST   | `/cars`              | Simulate selling a car       |
| DELETE | `/cars/:id`          | Remove a sold car (mock)     |

> Responses are returned in JSON format. Static or dynamic mode can be configured via environment variables or settings file.

## ⚙️ Configuration

Customize the behavior of the stub by modifying the config file or setting environment variables:

```env
RESPONSE_MODE=static   # or 'dynamic'
PORT=3000
```

## 📂 Folder Structure

```
car-sold-api-stub/
├── data/               # Sample car sale data
├── routes/             # API route handlers
├── config/             # Configuration files
└── app.js / app.py     # Main entry point
```

## ✅ Use Cases

- Frontend development without backend dependency
- Mock server for integration tests
- API contract validation
- Educational/demonstration purposes

## 📄 License

This project is licensed under the [MIT License](LICENSE).

## 🙌 Contributions

Pull requests are welcome! For major changes, please open an issue first to discuss what you would like to change.

---

Made with ❤️ to help teams move faster.
