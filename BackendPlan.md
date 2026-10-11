# Backend starting plan

[Project overview](README.md) · [General assignment](GeneralAssignment.md) · [Swimming pool assignment](Kupalisko.md)

Start with a running application and authentication, then build one complete flow:
**a customer logs in, sees a scheduled course, enrolls, and sees the enrollment in
their history**. This gives all three teammates something concrete to integrate.

The team has chosen **Laravel (PHP)** and **Bootstrap**. This plan proposes Blade
templates styled with Bootstrap in one Laravel application. MySQL is the planning
baseline from the assignment; confirm it with the database teammate. Hosting and
the Laravel version remain open. The implementation decisions below are proposals,
separate from the assignment requirements.

Check hosting first: the assignment mentions PHP 8.1 on Eva, while Laravel 13
requires PHP 8.3 or newer. Confirm the actual available runtime before choosing a
Laravel version or host. See the official [Laravel release requirements](https://github.com/laravel/docs/blob/13.x/releases.md).

## 1. Agree on the boundaries together

Have a short team discussion before building separate pieces. Record these
decisions in this file as they become final:

| Decision | What to settle |
| --- | --- |
| Stack and hosting | Laravel version, relational database, deployment target, and supported PHP version. Laravel and Bootstrap are already chosen. |
| Frontend integration | Proposed: Blade templates styled with Bootstrap. You supply controller data and form actions; the frontend teammate owns views and styling. |
| Authentication | Use Laravel browser-session authentication; agree on the inactivity timeout and enforce it on the server. |
| Roles | Administrator, instructor/lifeguard, and customer; an anonymous visitor needs no account. Decide whether one account can have multiple roles. |
| Course structure | Distinguish a course from its dated sessions. Decide whether customers enroll in a whole course or individual sessions. Track attendance per session. |
| Pool occupancy | Decide who records entry/exit and how movement between pools is recorded. Occupancy must reflect visitors actually present. |
| Admission products | Define single-entry, timed, entry-count, and day-based validity, including when validity starts and when an entry is consumed. |
| Purchase flow | Agree on how purchases are confirmed. The assignment does not specify a payment provider; document any simulated payment behavior. |

Also decide whether course participants count toward a pool's occupancy and how
scheduled courses affect free-swimming capacity. These rules affect both schema
and backend logic, so settle them with the database teammate.

## 2. Give each teammate a useful first task

| Owner | Start with | Handoff |
| --- | --- | --- |
| You — backend | Application setup, configuration, authentication, permission checks, and enrollment logic. | Runnable app, agreed routes/actions, example outputs, and validation errors. |
| Database teammate | Users/roles, pools, courses/sessions, and enrollments; Laravel migrations, Eloquent relationships, factories, and seeders. | Table/model names, relationships, constraints, setup command, and example records. |
| Frontend teammate | Bootstrap layout and Blade views for login, course list/detail, enrollment, and customer history. | Screens wired to the agreed view variables and named routes, including full-course and validation states. |

You and the database teammate should agree on model names before either writes
queries. Let that teammate own schema changes initially; coordinate any new
column or relationship with them. They can take pool/course maintenance backend
work once the shared setup is ready.

For each screen, agree on the named route, allowed roles, input fields, Blade view
variables, and validation errors. The frontend teammate can work from sample data
while you implement the controllers.

## 3. Your first work session

1. **Create the Laravel application skeleton after checking the host.** Keep these
   documents when initializing the repository. Configure MySQL (or the agreed
   relational database), provide `.env.example` without credentials, and document
   startup. Update the existing FuelPHP-oriented `.gitignore` for Laravel before
   committing: exclude `.env`, `vendor/`, `node_modules/`, and generated files;
   commit dependency lockfiles. Add a simple health page.
2. **Make deployment work immediately.** Put the minimal application on the chosen
   host, check that it responds, and verify a database connection. Do this before
   relying on framework features the host may not support.
3. **Connect the initial database work.** Run your teammate's migrations and seeds.
   Start with accounts for each role, a pool, and a scheduled course with available
   places. Until these are ready, work on configuration and the interface contract.
4. **Implement login, current-user lookup, and logout.** Use Laravel's password
   hashing and session authentication. Regenerate the session after login; on
   logout, invalidate it and regenerate the CSRF token. Enforce inactivity expiry
   on the server and reject inactive accounts. See [Laravel authentication](https://github.com/laravel/docs/blob/13.x/authentication.md).
5. **Add shared authorization checks.** Protect staff/admin operations and scope
   customer reads and updates to the signed-in customer. Never accept a role or
   customer identity from a form as authorization.
6. **Connect one frontend screen.** Show the current user's login state and make
   login/logout work through the actual frontend. Resolve integration issues now.

**First checkpoint:** all three teammates can start the same app, initialize the
database, and log in; a customer cannot access an administrator action.

### Your first Laravel files

These are proposed file names, to create after application setup:

| File or directory | Your task |
| --- | --- |
| `routes/web.php` | Define public routes and protected route groups with named actions. |
| `app/Http/Controllers/Auth/AuthenticatedSessionController.php` | Handle the login form, login submission, and logout. |
| `app/Http/Middleware/EnsureAccountIsActive.php` | Reject deactivated accounts on authenticated requests, including existing sessions. |
| `app/Policies/` | Express role and record-level permissions for courses, profiles, and staff actions. |
| `app/Http/Requests/` | Validate form inputs and return field-specific errors. |
| `app/Http/Controllers/CourseController.php` | Supply the public course list and detail views. |
| `app/Http/Controllers/EnrollmentController.php` | Accept enrollment requests and show the customer's enrollment history. |
| `app/Actions/EnrollInCourse.php` | Perform the enrollment transaction and capacity checks. |
| `tests/Feature/` | Verify authentication, authorization, enrollment, and validation behavior. |

The frontend teammate owns `resources/views/` and Bootstrap styling. Agree on
shared form conventions: `@csrf` for state-changing forms, `@error` for field
errors, and `old()` for non-sensitive previous values. The database teammate
initially owns `database/migrations/`, `database/seeders/`, and Eloquent model
relationships. Coordinate shared model changes rather than duplicating models.

Use Laravel's [authorization](https://github.com/laravel/docs/blob/13.x/authorization.md),
[Blade](https://github.com/laravel/docs/blob/13.x/blade.md), and
[validation](https://github.com/laravel/docs/blob/13.x/validation.md) documentation
for these integration points; UI visibility checks must accompany server checks.

## 4. Build course enrollment next

Implement these actions in order. Agree on Laravel route names with the frontend
teammate; the behavior and permissions below are the shared contract.

| Action | Access | Required behavior |
| --- | --- | --- |
| List/view courses | Public | Show schedule, instructor, capacity, and available places. |
| Enroll | Customer | Use the signed-in customer; reject duplicates, unavailable courses, and full capacity. |
| View own enrollments | Customer | Return only that customer's enrollment history. |
| Create/update courses | Instructor/lifeguard | Validate schedule and capacity; define which staff can edit which courses. |
| Record attendance | Instructor/lifeguard | Record attendance for an enrolled participant in the relevant course session. |

Keep request handling small: validate input, check permission, call the operation,
and produce a response. Put enrollment rules in one shared operation so every
entry point applies the same checks.

### Make the last place safe

A capacity check followed by a separate insert can allow two simultaneous
requests to claim the last place. Agree on transaction handling with the database
teammate:

1. Begin a database transaction and lock the row representing the capacity being
   allocated (the course or session, according to your enrollment model).
2. Recheck availability, existing enrollment, and current enrollment count inside
   that transaction using the selected database's appropriate locking behavior.
3. Insert only when space remains, then commit; otherwise return a useful error.
4. Add a database uniqueness constraint for the customer and enrollment target.
   All operations that change the same capacity must follow the same locking rule.

In Laravel, place the operation inside `DB::transaction()` and coordinate
`lockForUpdate()` queries with the database teammate. See the official
[transaction](https://github.com/laravel/docs/blob/13.x/database.md) and
[pessimistic locking](https://github.com/laravel/docs/blob/13.x/queries.md) documentation.

**Second checkpoint:** the complete login → course list → enrollment → history
flow works. Duplicate enrollment is rejected, and two requests for the final
place produce exactly one successful enrollment.

## 5. Continue in this order

| Order | Backend work | Important rule |
| --- | --- | --- |
| 1 | Finish account management and profile editing | Admins add/edit/deactivate accounts and manage roles; customers edit only permitted fields of their own profile. Decide how customers obtain accounts. |
| 2 | Finish pool/course management and attendance | Validate capacities; reject a capacity reduction that conflicts with active occupancy or existing enrollments. |
| 3 | Ticket products, purchase records, and passes | Calculate price and validity on the server; retain purchased terms even if the catalog changes later. |
| 4 | Pool check-in, check-out, and admission history | Atomically validate the ticket/pass, enforce pool capacity, record the visit, and consume entitlement when appropriate. Prevent duplicate active admissions and double consumption. |
| 5 | Incident reports | Staff can record incidents with relevant pool/session and time. |
| 6 | Public occupancy, price list, and opening hours | Return useful public information without exposing customer records. |

A ticket purchase is distinct from physical admission. Buying a pass should not
increase pool occupancy. Checkout must release occupancy, and repeat checkout
must not release it twice. A timed ticket expiring does not by itself prove that
the visitor physically left; define the staff workflow for overstays.

Implement required features before optional time-slot reservations, live push
updates, loyalty programs, or family discounts.

## 6. Agree on database support, without taking over its implementation

Review the following concepts with the database teammate. These are candidate
entities, not a prescribed schema:

- Accounts and roles, including account activation/deactivation.
- Pools and their capacities.
- Courses, dated sessions, instructors, enrollments, and attendance.
- Ticket products, purchase records, and customer tickets/passes.
- Actual pool visits with entry/exit times and the entitlement used.
- Incident reports; price-list and opening-hours data as appropriate.

Ask for foreign keys, required-field constraints, appropriate uniqueness rules,
indexes supporting the core queries, and a repeatable initialization process.
Agree on deletion/deactivation behavior so user, course, and purchase history is
preserved where needed. Seed useful scenarios: a full course, a nearly full pool,
an expired pass, and accounts for all roles.

## 7. Verify behavior as you build

- Login succeeds and fails correctly; logout, inactivity expiry, and account
  deactivation prevent further authenticated use.
- Anonymous users and customers cannot call staff/admin actions directly.
- One customer cannot read or modify another customer's profile, purchases, or history.
- Invalid submissions produce field errors and preserve valid non-sensitive inputs.
- Duplicate enrollment and concurrent attempts for the last place are handled safely.
- Pool capacity, pass expiry, remaining entries, and repeated check-in/check-out
  cannot cause overcapacity or inconsistent entitlement/occupancy records.
- A fresh database initializes successfully and the core flow runs on the actual
  host and through the frontend in Chrome and Firefox.

Use the project's chosen relational database for transaction/concurrency checks.
Document each implemented use case and its controller/action as you go; this feeds
the required `doc.html`. Keep demonstration credentials out of publicly served
README/documentation files, as required by the general assignment.
