# IIS — Swimming Pool Information System

VUT FIT project for managing swimming pools, admission tickets, passes, courses,
attendance, and customer accounts.

## Project documents

| Document | Purpose |
| --- | --- |
| [General assignment](GeneralAssignment.md) | Course requirements, implementation constraints, and submission rules. |
| [Swimming pool assignment](Kupalisko.md) | Required features and user roles for our chosen topic. |
| [Backend starting plan](BackendPlan.md) | Initial team responsibilities, implementation order, and acceptance checks. |

The assignment documents are in Czech. The implementation plan is in English and
contains proposed team decisions, separate from the assignment requirements.

## Initial team split

| Person | Primary responsibility | First deliverable |
| --- | --- | --- |
| Rucko | Backend application logic, authentication, permissions, and integration | Running application skeleton, then login and a working course enrollment flow. |
|Fifi | Relational schema, migrations, constraints, sample data, and some backend work | Agreed schema and repeatable database initialization. |
| Rastik | Pages, forms, navigation, and integration with backend data | Public course list and login/enrollment screens using agreed example data. |

These are initial ownership areas. Everyone can contribute across the application
as the project develops; coordinate changes to shared interfaces and migrations.

## Current status

This repository currently contains project documentation. The team has chosen
**Laravel (PHP)** for the backend and **Bootstrap** for the frontend. The proposed
integration is Laravel Blade templates styled with Bootstrap. Hosting, the Laravel
version, and the database engine remain to be confirmed; MySQL is the assignment's
default. No application code or schema has been added yet.

## Key assignment constraints

- Use a relational database; SQLite is not allowed.
- Implement all required user roles and validate inputs on the server.
- Prevent pool admissions and course enrollments beyond capacity.
- Provide login, logout, and automatic logout after inactivity.
- Deploy a usable application early and populate it with demonstration data.

## Submission reminders

Dates and requirements below come from the [general assignment](GeneralAssignment.md).

| Item | Requirement |
| --- | --- |
| Submission deadline | 22 November 2026, 23:59. |
| Hosted application | Available through at least 13 December 2026. |
| Archive | `vas_login.zip`, maximum 5 MB; own source and data, excluding third-party libraries. |
| Database setup | SQL script or another repeatable schema initialization mechanism. |
| Documentation | Required `doc.html` template, including use-case implementation mapping and dependency versions. |
| Demonstration | Approximately five-minute narrated video, linked from the documentation. |

Markdown planning files do not replace the required `doc.html` submission.
