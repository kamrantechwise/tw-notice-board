# Technology Wisdom Digital Notice Board

Project scope, version 2 · 14 December 2026 · Draft for team review

## 1. Purpose

A digital notice board on an office TV that shows company announcements, events and updates to all employees. One admin panel controls the content. Employees only look at the screen, so they need no login or app.

## 2. Parts of the system

| **Part**    | **What it does**                                                    | **Used by**   |
|-------------|---------------------------------------------------------------------|---------------|
| Admin panel | Add, change and hide content; upload pictures; post urgent messages | Admin or HR   |
| TV screen   | Shows all cards on one full screen and updates by itself            | All employees |

## 3. TV screen cards

| **Card**              | **Content**                                   |
|-----------------------|-----------------------------------------------|
| Company Announcements | Announcement, time and place                  |
| HR Notices            | Reminders such as timesheets and policies     |
| Employee Recognition  | Name, photo and appreciation message          |
| Events Calendar       | Current month with events and holidays marked |
| Safety Notice         | Safety and security reminders                 |
| KPI Dashboard         | Goal percentage ring and key measures         |
| Client Reviews        | Client name, star rating and feedback         |
| Welcome Board         | New joiner name, job title and photo          |
| Birthdays             | Today's and upcoming employee birthdays       |
| Training Updates      | Course, date, time and place                  |
| Office Updates        | Status of email, internet and servers         |
| Office Photo          | Company or event picture                      |

## 4. Features

- Secure admin login.
- Edit the text and picture of each card.
- Show or hide any card.
- Urgent red banner across the top of the screen.
- Full-screen display that suits a landscape TV.
- Changes reach the TV within one minute.
- The TV keeps showing the last content if the network drops.

## 5. Technical approach (proposed)

- Frontend: Laravel Blade templates with Bootstrap, designed for a 16:9 TV.
- Backend: Laravel with a MySQL database.
- Display: smart TV with a web browser, or a mini PC connected to the TV.
- Security: HTTPS, hashed passwords and a read-only link for the TV.

## 6. Out of scope

- Employee logins, portals or mobile apps.
- Read receipts, comments and reactions.
- Automatic links to HR, KPI or server monitoring systems; the admin enters this data.
- Multiple office locations.

## 7. Acceptance criteria

- Only a signed-in admin can change content.
- A saved change appears on the TV within one minute.
- All visible cards fit on one TV screen without scrolling.
- Hidden cards do not appear.
- Text is readable from the normal viewing distance.

## 8. Current demo

A clickable demo shows the design. It uses sample data, has no login and saves only in one browser. A picture of the TV screen is at the end of this file.

## 9. To confirm

- TV size and resolution.
- Who will manage the content.
- Official logo and brand colors.
- Which cards are needed at launch.
- Is Urdu text needed?

## TV screen demo

![Notice board cards on the office TV screen](TW-Notice-Board-Demo.png)

Demo view with sample names, figures and reviews.
