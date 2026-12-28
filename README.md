# DCIT 201 Assignment 2: Object-Oriented PHP

**Name:** Albert Nagotey  
**Student ID:** 224900079  
**Repository:** https://github.com/YOUR-USERNAME/dcit201-assignment2-php-224900079

## How to run

PHP 8.1 or later is required. From the top folder:

```
cd q1-encapsulation && php index.php && cd ..
cd q2-inheritance && php index.php && cd ..
cd q3-polymorphism && php index.php && cd ..
cd q4-abstraction && php index.php && cd ..
```

## Question 1

### Output

```
Record: 12345678, Ama Mensah
Average with no scores: 0
DCIT 201 = 85: added
DCIT 203 = 72.5: added
MATH 223 = 44: added
DCIT 205 = 105 (above 100): rejected
DCIT 205 = -1 (below 0): rejected
DCIT 201 = 90 (duplicate): rejected
dcit201 = 60 (bad code): rejected
Score for DCIT 203: 72.5
Courses: 3
Average: 67.17
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: F
Grade for STAT 111: N/A
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Outside access: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **who** can reach a property: only code inside the class. `readonly` controls **how often** it can be written: once, after which it cannot change, even from inside the class.

`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because outside code could otherwise add invalid or duplicate scores. It cannot be readonly, because `addScore()` must keep adding to it.

## Question 2

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-01
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A15 (EL-002) - GHS 2,000.00, 24 months warranty, 128 GB storage
FD-001 expired on 2026-12-28? No
FD-002 expired on 2026-12-28? Yes
After 10% off: Galaxy A15 (EL-002) - GHS 1,800.00, 24 months warranty, 128 GB storage
New price: 1800
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README

`$name` is protected, so subclasses can use it, and `SmartPhone` is a subclass of `Product` through `ElectronicItem`. `$sku` is private, so only code written in `Product` can use it. Inside `SmartPhone`, reading `$this->sku` gives an "Undefined property" warning. `SmartPhone` gets the value through `getSku()`.

I added this method to `FoodItem`:

```php
public function getSku(): string { return "X"; }
```

PHP stopped with this error:

```
Fatal error: Cannot override final method Product::getSku() in products.php on line 46
```

`getSku()` is declared `final` in `Product`, so no subclass may redefine it. PHP rejects it when it loads the class, before the tests run. I removed the method afterwards.

## Question 3

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

### In your README

`checkout()` only knows that it receives a `PaymentMethod`, so it can call `getName()` and `getFee()`. At run time PHP calls the version belonging to the actual object, so the result differs although the function does not change.

To support a gift voucher I would add a class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, then create an object of it. I would not change `checkout()`, the interface or the other payment classes.

## Question 4

### Output

```
id,name,score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,64
3 records. Generated on 2026-12-28
Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| id | name | score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Owusu | 64 |

3 records. Generated on 2026-12-28
Saved to output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is `final` so every report follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format does these differently, so every concrete subclass must supply them.

- The interface `Exportable` says what an exporter can do. `saveReport()` depends only on this.
- The abstract class `ReportExporter` holds the shared data and the shared export steps, and cannot be instantiated.
- The trait `Timestampable` is a reusable method that any class can include, without needing a parent-child relationship.
