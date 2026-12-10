# Bookstore

A small WordPress plugin built while following the [Beginner WordPress Developer](https://learn.wordpress.org/course/beginner-wordpress-developer/) course on Learn WordPress, as part of the WordPress Credits Developer Track.

## Features

- **Book** custom post type (`book`), available in the block editor and the REST API, with an archive at `/books/`.
- **Genre** taxonomy (`genre`), hierarchical like categories, shown as a column in the Books list.
- **ISBN** field (`isbn` post meta), stored as a sanitized string, exposed in the REST API and shown below the content of each book.

## Adding an ISBN

1. Edit a book in the block editor.
2. Open **Options (⋮) → Preferences → General** and turn on **Custom fields**.
3. In the **Custom Fields** panel below the content, add a field named `isbn` with the book's number.

## Installation

1. Copy the `bookstore` folder into `wp-content/plugins/`.
2. Activate **Bookstore** in **Plugins**.
3. Go to **Settings → Permalinks** and click **Save** so the `/books/` URLs work.

## Requirements

- WordPress 6.5 or later
- PHP 7.4 or later

## License

GPL-2.0-or-later
