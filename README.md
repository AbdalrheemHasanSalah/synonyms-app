# Synonyms Finder — CI/CD Project

**Course:** UNIX Environment and Tools — An-Najah National University
**Instructor:** Dr. Ahmed Awad
**Year:** 2026

A simple web application that returns the synonyms of an English word,
built and deployed through a fully automated CI/CD pipeline:
**GitHub → Jenkins → Docker**.

---

## Team

| Member | GitHub | Responsibility |
|--------|--------|----------------|
| [Name 1] | [@AbdalrheemHasanSalah](https://github.com/AbdalrheemHasanSalah) | Database (`db/init.sql`), GitHub repository |
| [Name 2] | [@rashadghorbia123-ux](https://github.com/rashadghorbia123-ux) | Upload script (`push.sh`), Docker, Jenkins, official server |
| [Name 3] | [@Ayham] | Web application (`src/index.php`) |

---

## How It Works

```
Developers ──push.sh──► GitHub ──Poll SCM──► Jenkins ──build & deploy──► Docker
                                                                          │
                                         ┌────────────────────────────────┘
                                         ▼
                              web (PHP + Apache) ──► db (MySQL)
                                  port 8081
```

1. A developer runs `./push.sh` to upload code to GitHub.
2. Jenkins checks GitHub every minute (Poll SCM) and pulls any new commit on `main`.
3. Jenkins tests the code, builds the Docker image, and redeploys the containers.
4. Clients open the app in the browser and see the latest version.

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Server | Ubuntu Server 26.04 LTS (VirtualBox VM) |
| Frontend | HTML / CSS |
| Backend | PHP 8 (mysqli, prepared statements) |
| Database | MySQL 8.4 |
| Version control | Git + GitHub |
| CI/CD | Jenkins |
| Containers | Docker + Docker Compose |
| Remote development | VS Code + Remote-SSH |

---

## Project Structure

```
synonyms-app/
├── db/
│   └── init.sql            # Creates the database, table, and sample words
├── src/
│   └── index.php           # GUI (form) + logic (search synonyms)
├── Dockerfile              # Image for the web app (PHP + Apache)
├── docker-compose.yml      # Runs web + db containers together
├── push.sh                 # Bash script that automates uploading to GitHub
└── README.md
```

---

## Run With Docker

```bash
docker compose up -d --build
```

Then open: `http://<SERVER-IP>:8081`

Stop the app:

```bash
docker compose down        # keep database data
docker compose down -v     # also delete database data (re-runs init.sql)
```

---

## Upload Code (push.sh)

```bash
./push.sh "your commit message"
```

The script:
- Shows the current user and branch.
- Stages all changes, commits them, then pushes to the current branch.
- Asks for a message if none is given.
- Also completes merge-conflict fixes and uploads commits that were not pushed yet.

Team workflow:

```bash
git checkout main && git pull          # get the latest code
git checkout -b feature-name           # work on a separate branch
./push.sh "describe the change"        # upload
# then open a Pull Request on GitHub and merge it into main
```

---

## Jenkins Job

- **Type:** Freestyle project
- **Source Code Management:** Git → `https://github.com/AbdalrheemHasanSalah/synonyms-app.git` → branch `*/main`
- **Trigger:** Poll SCM → `* * * * *` (every minute)
- **Build step (Execute shell):**

```bash
set -e
echo "===== TEST ====="
for f in src/*.php; do php -l "$f"; done
echo "===== BUILD ====="
docker compose -p synonyms build
echo "===== DEPLOY ====="
docker compose -p synonyms down -v
docker compose -p synonyms up -d
echo "===== CHECK ====="
for i in $(seq 1 30); do
  curl -sf http://localhost:8081 > /dev/null && echo "App is UP" && exit 0
  sleep 2
done
exit 1
```

---

## Ports

| Port | Service |
|------|---------|
| 22 | SSH |
| 80 | Apache (host) |
| 8080 | Jenkins |
| 8081 | Synonyms Finder (Docker) |

---

## Security

- **SQL Injection** is prevented using prepared statements (`mysqli_prepare`).
- **XSS** is prevented using `htmlspecialchars` on all output.
- Database settings are read from **environment variables**, so the same code works locally (`localhost`) and in Docker (`db`).

---

## Test Cases

| Input | Expected Result |
|-------|-----------------|
| `happy` | glad, joyful, cheerful |
| `HAPPY` | same result (case-insensitive) |
| `computer` | No synonym found |
| *(empty)* | Please enter a word |
| `' OR '1'='1` | No synonym found (injection blocked) |