# Test Log – FurReal (Pet Adoption)

Tested by the group on a fresh `php artisan migrate:fresh --seed` with `composer run dev`. All 29 cases passed.

Demo accounts used: Admin `admin@furreal.com` / `adminpassword`, Mai `mai@example.com` / `password123` (owns pets 5–7), Rya `rya@example.com` / `password123` (owns pets 8–10). Pets 1–4 are owned by the admin.

## Manual test cases (Section I)

| # | Test | Expected result | Pass / Fail |
|---|---|---|---|
| 1 | Guest opens the pet list and a pet detail page | Pages show, with no edit or delete controls | Pass |
| 2 | Guest opens `/pets/create` by typing the URL | Redirected to the login page | Pass |
| 3 | Register a new account | Account created, logged in, name shown in the navigation | Pass |
| 4 | Log in with a wrong password | Error message shown, email kept in the field | Pass |
| 5 | Mai edits her own pet (Coco, pet 5) | Saves and shows the success message | Pass |
| 6 | Mai opens `/pets/1/edit` (a pet she does not own) | 403 Forbidden | Pass |
| 7 | Mai (non-admin) opens `/admin/dashboard` | 403 Forbidden | Pass |
| 8 | Admin edits any pet | Allowed | Pass |
| 9 | Apply for a pet, approve or reject it as admin, then withdraw another application (attach, update pivot, detach) | Each change appears on the page and in the database | Pass |
| 10 | Admin opens a shelter page | Medical records reached through the shelter's pets are shown | Pass |
| 11 | Submit the pet form with invalid data | Errors shown, old input kept, nothing saved | Pass |
| 12 | Open `/pets` before and after adding more pets (query count line at the bottom) | Same number of queries (3) regardless of the number of rows | Pass |
| 13 | Admin deletes a pet that has medical records | Pet and its medical records are removed (cascade) | Pass |
| 14 | Apply for the same pet twice | "You have already applied for this pet." and only one pivot row | Pass |
| 15 | Apply with an invalid phone number (`12345`) | Custom PhilippinePhoneNumber rule shows an error, old input kept, nothing saved | Pass |
| 16 | Apply for a pet whose status is not Available | Redirected to the pet page with the "no longer available" message | Pass |
| 17 | Admin approves a pending application | Pivot status becomes Approved and the pet status becomes Adopted | Pass |
| 18 | Admin deletes a shelter that still has pets | Blocked with an error message (restrictOnDelete); shelter and pets remain | Pass |
| 19 | Log out using the navigation button | POST logout, session invalidated, redirected home as guest | Pass |

## Our own test cases

| # | Test | Expected result | Pass / Fail |
|---|---|---|---|
| 20 | Apply for a pet you posted yourself (Mai applies for pet 5) | "You cannot apply for a pet you posted." and no pivot row | Pass |
| 21 | Mai posts a pet, and a tampered request sends `status=Adopted` | Pet is saved as Available, and the poster is the logged-in user | Pass |
| 22 | Mai edits her pet while devtools adds a `user_id=1` field | Field is ignored, `user_id` is unchanged | Pass |
| 23 | Admin approves one of two pending applications for the same pet | The other pending application becomes Rejected | Pass |
| 24 | Admin tries to approve or reject an application that is already decided | "This application has already been decided." and nothing changes | Pass |
| 25 | Six wrong logins within one minute | The sixth attempt is blocked (429 Too Many Requests) | Pass |
| 26 | Open `/pets` and the Post a Pet form at 375px width | Readable, no sideways scrolling | Pass |
| 27 | Create a shelter with an existing name; then edit a shelter and keep its own name | Duplicate is blocked; the shelter's own name saves (unique with ignore) | Pass |
| 28 | Open `/admin/dashboard` and read the query count | Shows 9 queries, and the number stays the same as the data grows | Pass |
| 29 | Submit the pet form with a tampered species (`Rabbit`) or gender | Validation error, nothing saved | Pass |

## Query counts

| Page | Queries | Why |
|---|---|---|
| `/pets` (public list) | 3 | pagination count + 8 pets + shelters loaded with `with('shelter')` |
| `/admin/dashboard` | 9 | 4 counts + recent pets (2) + recent applications with users and pets (3) |

The numbers stay the same no matter how many rows are on the page, because every list uses eager loading (`with`) and `withCount`. `Model::preventLazyLoading()` is on outside production and raises no violations.
