# DCIT 201 Assignment 2 – Object-Oriented Programming in PHP

**Name:** Rukaya Saaka  
**Student ID:** 22488862  
**Course:** DCIT 201 – Programming I  
**Repository:** https://github.com/saaka-rukaya/dcit201-assignment2-php-22488862

## Project Overview

This assignment demonstrates four Object-Oriented Programming principles in PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder and has a separate test program.

## Requirements

- PHP 8.1 or later
- Command-line terminal

## How to Run the Programs

Open the terminal in the main project folder and run:

**Question 1 – Encapsulation**
```bash
php q1-encapsulation/index.php
```

**Question 2 – Inheritance**
```bash
php q2-inheritance/index.php
```

**Question 3 – Polymorphism**
```bash
php q3-polymorphism/index.php
```

**Question 4 – Abstraction**
```bash
php q4-abstraction/index.php
```

## Question 1 – Encapsulation

The StudentRecord class manages student information and academic scores.

**Test results:**
- Valid scores were accepted.
- Invalid scores and duplicate course codes were rejected.
- The average score was 78.33.
- Grades were calculated correctly.
- Empty names were rejected.
- Private scores could not be accessed directly.
- The readonly student ID could not be changed.

**Explanation:**

A private property can only be accessed within its class, while a readonly property can be assigned once and cannot be changed afterwards.

The student ID is public readonly because it should be accessible but should not change. The scores are private because they should only be managed through methods that validate the information.

## Question 2 – Inheritance

The Product class is the parent class. FoodItem and ElectronicItem inherit from it, while SmartPhone inherits from ElectronicItem.

**Test results:**
- Food and electronic product summaries were displayed.
- Expiry dates were checked.
- The smartphone inherited product and electronic features.
- A 10% discount reduced the phone price from GHS 4,000 to GHS 3,600.
- Inheritance checks returned true.

**Explanation:**

SmartPhone can access the name because it is protected in the parent class. However, it cannot access the SKU directly because SKU is private.

It can access the SKU through the public getSku() method.

The getSku() method is final, so a child class cannot override it. Attempting to override it would cause an error because final methods cannot be overridden.

## Question 3 – Polymorphism

The PaymentMethod interface is implemented by MobileMoney, CardPayment, CashPayment and BankTransfer.

**Test results for GHS 200:**

| Payment method | Fee | Total |
|---|---:|---:|
| MTN Mobile Money | GHS 2.00 | GHS 202.00 |
| Card Payment | GHS 5.00 | GHS 205.00 |
| Cash | GHS 0.00 | GHS 200.00 |
| GCB Bank Transfer | GHS 3.50 | GHS 203.50 |

Total fees: GHS 10.50.

The invalid phone number test also correctly displayed an error message.

**Explanation:**

Polymorphism allows different classes to use the same interface while providing their own implementations of its methods.

To add a gift voucher payment method, I would create a GiftVoucher class that implements PaymentMethod and defines getName() and getFee().

## Question 4 – Abstraction

The Exportable interface, Timestampable trait and abstract ReportExporter class are used to create CSV and Markdown reports.

**Test results:**
- CSV report was generated.
- Markdown report was generated.
- Both reports were saved in the output folder.
- Attempting to instantiate the abstract ReportExporter class produced the expected error.

**Explanation:**

An abstract method is declared without its implementation and must be implemented by a child class. A final method cannot be overridden by child classes.

An interface defines methods that implementing classes must provide. An abstract class can contain both implemented and abstract methods. A trait allows reusable methods to be shared across classes.

## AI Use Statement

I used ChatGPT to help me understand the assignment requirements,  troubleshoot errors and understand the programming concepts. I tested the programs and used the explanations to improve my understanding of the work.

## Project Structure

- q1-encapsulation: Student academic record management.
- q2-inheritance: Product inheritance and specialization.
- q3-polymorphism: Different payment methods.
- q4-abstraction: CSV and Markdown report generation.
- README.md: Project documentation and explanations.
## Generated Report Files

Question 4 generates two report files:

- output/student_report.csv
- output/student_report.md

Both files are saved inside the q4-abstraction folder.