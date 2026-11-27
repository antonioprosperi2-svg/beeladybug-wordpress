# Security Policy

## Supported versions

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | Yes                |

## Reporting a vulnerability

Please report a security issue privately. Do not open a public GitHub issue, and do not post exploit details in the WordPress.org support forum.

Contact Antonio Prosperi through https://beeenginejs.com. Include the plugin version, the WordPress and PHP versions, and a description that lets the problem be reproduced. You can leave out a full exploit if a description of the impact is enough.

There is no bug bounty.

A report is acknowledged once it has been seen. You will be told when a fix is released. Please give the project time to ship the fix before you publish the details.

## Scope

The WordPress plugin loads the inspector only on the public site, and only for a logged-in user with the `manage_options` capability. The open or closed choice is stored in that browser's `localStorage`. It is not saved in the database.

Problems that require an administrator to already be logged in, and that only affect that administrator's own browser, are usually outside this policy. A flaw that lets someone else run the inspector, read data they should not see, or change the site is in scope.
