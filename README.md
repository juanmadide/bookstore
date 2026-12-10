# Bookstore

A small WordPress plugin built while following the [Beginner WordPress Developer](https://learn.wordpress.org/course/beginner-wordpress-developer/) course on Learn WordPress, as part of the WordPress Credits Developer Track.

## Features

- **Book** custom post type (`book`), available in the block editor and the REST API, with an archive at `/books/`.
- **Genre** taxonomy (`genre`), hierarchical like categories, shown as a column in the Books list.

## Installation

1. Copy the `bookstore` folder into `wp-content/plugins/`.
2. Activate **Bookstore** in **Plugins**.
3. Go to **Settings → Permalinks** and click **Save** so the `/books/` URLs work.

## Requirements

- WordPress 6.5 or later
- PHP 7.4 or later

## License

GPL-2.0-or-later
