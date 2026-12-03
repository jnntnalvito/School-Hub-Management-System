# Git Workflow

## Branches

| Branch | Purpose | Merges into |
|--------|---------|-------------|
| `main` | production-ready code, every commit is releasable and tagged | - |
| `develop` | integration branch for the next release | `main` (via release PR) |
| `feature/<short-name>` | one feature or task | `develop` (PR) |
| `fix/<short-name>` | non-urgent bug fix | `develop` (PR) |
| `hotfix/<short-name>` | urgent production fix | `main` **and** `develop` |
| `release/<x.y.z>` *(optional)* | stabilisation before a release | `main` and `develop` |

Examples: `feature/student-import`, `feature/attendance-module`, `fix/grade-average`.

## First-time setup

```bash
git init -b main
git add -A
git commit -m "chore: initial School Hub project setup"
git branch develop

# create an EMPTY repository on GitHub first, then:
git remote add origin git@github.com:<your-user>/school-hub.git
git push -u origin main
git push -u origin develop
```

## Daily flow

```bash
# 1. start from an up-to-date develop
git checkout develop
git pull origin develop

# 2. create a feature branch
git checkout -b feature/attendance-module

# 3. work and commit often
git add -A
git commit -m "feat(attendance): record attendance per lesson"

# 4. keep the branch current, then push
git fetch origin
git rebase origin/develop
git push -u origin feature/attendance-module

# 5. open a Pull Request: feature/attendance-module -> develop
#    after approval: "Squash and merge", then delete the branch
```

## Releasing

```bash
git checkout main && git pull origin main
git merge --no-ff develop -m "release: v1.0.0"      # or merge the PR on GitHub
git tag -a v1.0.0 -m "School Hub v1.0.0"
git push origin main --tags
```

## Hotfix

```bash
git checkout main && git pull origin main
git checkout -b hotfix/login-redirect
# fix, commit, push, open PR -> main
# after it is merged:
git checkout develop && git pull origin develop
git merge main            # bring the fix back into develop
git push origin develop
```

## Commit messages (Conventional Commits)

```
<type>(<scope>): <short summary>

feat(grades): add semester report card PDF
fix(import): reject duplicate student numbers
docs(readme): add installation steps
refactor(services): extract attendance summary
test(students): cover StudentService::create
chore(deps): update spatie/laravel-permission
```

Types: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`.

## GitHub settings (Settings -> Branches -> Add rule)

For both `main` and `develop`:

- Require a pull request before merging (at least 1 approval)
- Require status checks to pass (**Tests** workflow)
- Block force pushes and branch deletion
- Never commit `.env`; only `.env.example` is tracked
