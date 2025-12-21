# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

A Laravel application that displays images from Reddit subreddits (battlestations, workstations, macsetups, etc.) in a gallery format. Users can browse subreddit feeds and bookmark their favorite stations locally using browser localStorage.

## Tech Stack

- **Backend**: Laravel 12 with PHP 8.2
- **Frontend**: Blade templates, Tailwind CSS, Vanilla JavaScript
- **External API**: Reddit OAuth API for fetching subreddit posts
- **Asset Building**: Laravel Mix with webpack
- **Testing**: PHPUnit with Unit and Feature test suites
- **Authentication**: Basic auth (via app credentials for Reddit OAuth)

## Development Commands

### Laravel & PHP
```bash
a migrate              # Run database migrations
a tinker              # Interactive PHP REPL
a serve               # Start development server (usually port 8000)
php artisan test      # Run all tests
php artisan test tests/Unit/SomeTest.php  # Run specific test file
php artisan test --filter=testMethodName  # Run specific test method
```

### Frontend Building
```bash
npm run dev           # Development build (unminified, with source maps)
npm run watch         # Watch for CSS/JS changes and rebuild
npm run hot           # Hot reload development server
npm run prod          # Production build (minified, optimized)
```

### PHP Code Quality
After modifying PHP files, run:
```bash
php-cs-fixer fix app/  # Fix code style issues
```

## Code Architecture

### Reddit Integration (`app/Services/Reddit.php`)
- Single service class that handles all Reddit API communication
- Implements OAuth2 client credentials flow using Laravel's HTTP client
- Features:
  - **Caching**: Posts cached for 1 hour per subreddit (configurable via `CACHE_TTL`)
  - **Retry Logic**: Automatic retry up to 3 times on rate limits (HTTP 429)
  - **Error Handling**: Comprehensive logging of API errors and exceptions
  - **Post Filtering**: Only returns posts with images from `i.redd.it`
  - **Image Metadata**: Attaches default width/height and description to posts

### Routing (`routes/web.php`)
- Simple route structure with two patterns:
  1. **Hardcoded routes**: `/`, `/battlestations`, `/workstations`, `/macsetups`, `/shittybattlestations`, `/averagebattlestations`, `/bookmarks`
  2. **Dynamic route**: `/{subreddit}` catch-all for any subreddit name
- All routes pass posts data to views via `Reddit::posts($subreddit)`

### View Components
- **Main Views**: `battlestations.blade.php`, `workstations.blade.php`, `macsetups.blade.php`, `shittybattlestations.blade.php`
  - All use the same layout and loop through posts
  - Pass post data to `<x-image>` component

- **Image Component** (`resources/views/components/image.blade.php`)
  - Reusable component for displaying images with bookmark button
  - Accepts: `url`, `title`, `description`, `width`, `height`
  - JavaScript: Calls `BookmarkManager.toggleBookmark()` on button click

- **Bookmarks Page** (`resources/bookmarks/index.blade.php`)
  - Dynamically builds bookmark gallery from localStorage
  - Removes items when bookmark button clicked
  - Shows empty state when no bookmarks

### JavaScript

#### Bookmark Manager (`public/js/bookmarks.js`)
- Object-based architecture with methods for managing bookmarks
- Uses browser localStorage for persistence (key: `'bookmarks'`)
- Key methods:
  - `toggleBookmark(station, button)`: Add/remove bookmark and update UI
  - `getBookmarks()` / `saveBookmarks()`: localStorage interface
  - `initializeBookmarkStates()`: Mark already-bookmarked items on page load
  - `showToast()`: Display toast notifications using Toastify library

- **Data Structure**: Bookmarks stored as array of objects with `{url, title, description, width, height}`

#### Layout & Interaction (`resources/js/`)
- `layout.js`: Grid/column layout toggle with localStorage persistence
- `dropdown.js`: Navigation dropdown menu
- `modal.js`: Modal dialog functionality

### Configuration

#### Reddit API (`config/reddit-api.php`)
- Credentials loaded from environment:
  - `REDDIT_APP_ID`: OAuth app client ID
  - `REDDIT_APP_SECRET`: OAuth app client secret
  - User-Agent: Required for Reddit API (currently set to "Stations App by /u/fgoni")

#### Styling
- **Tailwind CSS**: Primary styling framework
- **Dark theme**: Gradient background (`#1a1a1a` to `#2d2d2d`)
- **Custom CSS** (`public/css/app.css`, `resources/css/app.css`):
  - Image container animations and hover effects
  - Bookmark button styling
  - Layout responsive behavior
  - Overlay effects for titles and descriptions

## Common Workflows

### Adding a New Subreddit Route
1. Add route to `routes/web.php` (or use existing catch-all `/{subreddit}`)
2. Route automatically calls `Reddit::posts($subreddit)`
3. Creates view with posts passed to `<x-image>` component
4. Bookmark functionality works automatically via shared JavaScript

### Modifying Cached Data
- Cache TTL: Change `CACHE_TTL` constant in `Reddit.php` (currently 3600 seconds)
- Cache key format: `posts.{subreddit}`
- Clear cache: `php artisan cache:clear`

### Styling Changes
1. Modify Tailwind classes in `.blade.php` files
2. Or edit CSS in `resources/css/app.css` or `public/css/app.css`
3. Run `npm run watch` during development
4. Run `npm run prod` before deployment

## Key Files Reference

| File | Purpose |
|------|---------|
| `app/Services/Reddit.php` | Reddit API client and caching logic |
| `routes/web.php` | Route definitions |
| `resources/views/components/image.blade.php` | Image card component with bookmark button |
| `public/js/bookmarks.js` | localStorage bookmark management |
| `resources/views/layouts/app.blade.php` | Main layout with asset loading |
| `config/reddit-api.php` | Reddit OAuth configuration |
| `tailwind.config.js` | Tailwind CSS configuration |

## Testing

- Test structure: `tests/Unit/` and `tests/Feature/`
- Run tests: `php artisan test`
- PHPUnit configured in `phpunit.xml` with code coverage support

## Environment Setup

Required `.env` variables:
```
REDDIT_APP_ID=your_app_id
REDDIT_APP_SECRET=your_app_secret
```

Optional:
- `CACHE_DRIVER`: Currently `file`, can use `redis` or `array` for testing
- `APP_ENV`: Set to `testing` for tests (auto-configured in phpunit.xml)
