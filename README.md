# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

- **Name:** Asiedu Samuel
- **Student ID:** 22468429
- **Repository:** https://github.com/samuelasiedu-lab/dcit201-assignment2-php-22468429

## How to Run Each Question
- **Question 1 (Encapsulation):** `php q1-encapsulation/index.php`
- **Question 2 (Inheritance):** `php q2-inheritance/index.php`
- **Question 3 (Polymorphism):** `php q3-polymorphism/index.php`
- **Question 4 (Abstraction):** `php q4-abstraction/index.php`

# Outputs
- Question 1: Verified validation rules, course count, average, grade mapping (`DCIT 201: A`, `DCIT 209: B`, `ECON 201: N/A`), empty name exception, blocked private `$scores` access, and blocked `readonly` `$studentId` mutation.
- Question 2: Verified `FoodItem` expiry check, `ElectronicItem` and `SmartPhone` summaries, 10% discount (`3800.00` -> `3420.00`), `instanceof Product`, and `get_parent_class` (`ElectronicItem`).
- Question 3: Verified `checkout()` across `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` on GHS 200.00 (total fees: GHS 10.50) and invalid mobile money phone rejection.
- Question 4: Verified CSV and Markdown table rendering, saved `q4-abstraction/output/lab-scores.csv` and `q4-abstraction/output/lab-scores.md`, and blocked direct `ReportExporter` instantiation.

# Notes
- Q1 (`private` vs `readonly`): `private` restricts visibility to `StudentRecord`, while `readonly` prevents reassignment after constructor initialization even when `public`. `$studentId` is `public readonly` for safe reading; `$scores` is `private` so validation in `addScore()` cannot be bypassed.
- Q2 (Inheritance & `final`): Multi-level inheritance shares pricing/SKU logic via `Product` and `ElectronicItem`. Marking `getSku()`, `getPrice()`, and `getSummary()` as `final` keeps core identifiers and formatting consistent across subclasses.
- Q3 (Polymorphism & `enum`): `PaymentMethod` lets `checkout()` accept any payment class without `if/else` chains, and `Network` constrains mobile money networks to valid backed cases.
- Q4 (Abstraction, Interface & Trait): `Exportable` defines the export contract, `Timestampable` reuses date stamping, and `ReportExporter` enforces the template workflow while leaving header/row formatting to `CsvExporter` and `MarkdownExporter`.

# AI Usage
I used AI assistant was used as a study and debugging aid during this assignment, not as a replacement for writing the solution. Specifically, it helped clarify PHP 8.1+ syntax (`declare(strict_types=1)`, `readonly`, backed enums, interfaces, traits, and abstract classes), explain VS Code/Git indicators, and organize the PowerShell commit flow. I wrote, edited, saved, and ran every file manually in VS Code, checked the outputs by hand, and verified the validation and error cases (such as rejected scores, blocked `readonly` edits, and abstract class instantiation).
