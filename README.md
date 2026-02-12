# 📸 InstaApp - Instagram Clone

A modern Instagram-like social media application built with Laravel (PHP) and Alpine.js.

## ✨ Features

### 🔐 Authentication & Authorization
- User registration with username validation
- Login with email or username
- Token-based API authentication (Laravel Sanctum)
- Protected routes and endpoints
- User session management

### 📝 Posts
- Create posts with image upload
- Add captions to posts
- Privacy settings (Public, Followers Only, Private)
- Delete own posts
- View posts in feed or grid layout

### ❤️ Likes
- Like/Unlike posts with double-tap support
- View like counts
- View likers list

### 💬 Comments
- Add comments to posts
- Reply to comments (nested comments)
- Delete own comments
- Post owner can delete any comment on their post

### 👥 User Profiles
- Customizable profile with avatar and bio
- Follow/Unfollow users
- View followers and following lists
- User search functionality
- Profile statistics (posts, followers, following)

### 🔒 Access Control
- **Public posts**: Visible to everyone
- **Followers-only posts**: Visible only to followers
- **Private posts**: Visible only to the owner
- Users can only edit/delete their own content

## 🛠 Tech Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Database**: SQLite (easily switchable to MySQL/PostgreSQL)
- **Authentication**: Laravel Sanctum
- **Frontend**: Blade + Alpine.js + Tailwind CSS
- **Storage**: Laravel Storage (local filesystem)
- **Architecture**: Clean Architecture (4-Layer)

## 🏗 Clean Architecture

The backend follows **Clean Architecture** principles with clear separation of concerns across 4 layers:

```
app/
├── Domain/                 # Enterprise Business Rules (innermost layer)
│   ├── Entities/           # Core business objects
│   │   ├── UserEntity.php
│   │   ├── PostEntity.php
│   │   └── CommentEntity.php
│   └── Repositories/       # Repository interfaces (contracts)
│       ├── UserRepositoryInterface.php
│       ├── PostRepositoryInterface.php
│       ├── LikeRepositoryInterface.php
│       └── CommentRepositoryInterface.php
│
├── Application/            # Application Business Rules
│   ├── DTOs/               # Data Transfer Objects
│   │   ├── RegisterDTO.php
│   │   ├── LoginDTO.php
│   │   ├── CreatePostDTO.php
│   │   ├── UpdatePostDTO.php
│   │   ├── CreateCommentDTO.php
│   │   └── UpdateProfileDTO.php
│   └── UseCases/           # Application-specific business logic
│       ├── Auth/
│       │   ├── RegisterUseCase.php
│       │   ├── LoginUseCase.php
│       │   └── UpdateProfileUseCase.php
│       ├── Post/
│       │   ├── GetPostsUseCase.php
│       │   ├── GetFeedUseCase.php
│       │   ├── GetPostUseCase.php
│       │   ├── CreatePostUseCase.php
│       │   ├── UpdatePostUseCase.php
│       │   └── DeletePostUseCase.php
│       ├── Like/
│       │   ├── ToggleLikeUseCase.php
│       │   └── GetLikersUseCase.php
│       ├── Comment/
│       │   ├── GetCommentsUseCase.php
│       │   ├── CreateCommentUseCase.php
│       │   └── DeleteCommentUseCase.php
│       └── User/
│           ├── GetUserProfileUseCase.php
│           ├── FollowUserUseCase.php
│           ├── UnfollowUserUseCase.php
│           └── SearchUsersUseCase.php
│
├── Infrastructure/         # Frameworks & Drivers (outermost layer)
│   └── Repositories/       # Concrete repository implementations
│       ├── EloquentUserRepository.php
│       ├── EloquentPostRepository.php
│       ├── EloquentLikeRepository.php
│       └── EloquentCommentRepository.php
│
└── Presentation/           # Interface Adapters
    ├── Controllers/Api/    # API Controllers
    │   ├── AuthController.php
    │   ├── PostController.php
    │   ├── LikeController.php
    │   ├── CommentController.php
    │   └── UserController.php
    ├── Requests/           # Form Request validation
    │   ├── RegisterRequest.php
    │   ├── LoginRequest.php
    │   ├── CreatePostRequest.php
    │   ├── UpdatePostRequest.php
    │   ├── CreateCommentRequest.php
    │   └── UpdateProfileRequest.php
    └── Resources/          # API Response formatting
        ├── UserResource.php
        ├── PostResource.php
        └── CommentResource.php
```

### Dependency Flow

```
Presentation → Application → Domain ← Infrastructure
     ↓              ↓           ↑          ↓
Controllers → Use Cases → Entities ← Repositories
                  ↓                      ↓
                DTOs               Eloquent Models
```

### Key Principles

1. **Dependency Rule**: Inner layers know nothing about outer layers
2. **Entities**: Pure business objects with no framework dependencies
3. **Use Cases**: Encapsulate and implement all application business rules
4. **Repository Pattern**: Abstract data access behind interfaces
5. **Dependency Injection**: Configured in `AppServiceProvider.php`

### Benefits

- ✅ **Testability**: Business logic can be tested in isolation
- ✅ **Maintainability**: Changes in one layer don't affect others
- ✅ **Flexibility**: Easy to swap implementations (e.g., database)
- ✅ **Clarity**: Clear boundaries and responsibilities

## 🚀 Installation

1. **Clone the repository**
\`\`\`bash
git clone <repository-url>
cd instaapp
\`\`\`

2. **Install dependencies**
\`\`\`bash
composer install
\`\`\`

3. **Environment setup**
\`\`\`bash
cp .env.example .env
php artisan key:generate
\`\`\`

4. **Database setup**
\`\`\`bash
php artisan migrate
php artisan db:seed  # Optional: seed demo data
\`\`\`

5. **Storage link**
\`\`\`bash
php artisan storage:link
\`\`\`

6. **Run the server**
\`\`\`bash
php artisan serve
\`\`\`

7. **Access the app**
Open http://127.0.0.1:8000 in your browser

## �� Demo Accounts

After running the seeder, you can login with:

| Email | Password |
|-------|----------|
| demo@example.com | password |
| john@example.com | password |
| jane@example.com | password |

## 📡 API Endpoints

### Authentication
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | \`/api/register\` | Register new user |
| POST | \`/api/login\` | Login user |
| POST | \`/api/logout\` | Logout (auth required) |
| GET | \`/api/me\` | Get current user |
| POST | \`/api/profile\` | Update profile |

### Posts
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | \`/api/posts\` | Get all visible posts |
| GET | \`/api/feed\` | Get feed posts (auth required) |
| POST | \`/api/posts\` | Create post (auth required) |
| GET | \`/api/posts/{id}\` | Get single post |
| PUT | \`/api/posts/{id}\` | Update post (owner only) |
| DELETE | \`/api/posts/{id}\` | Delete post (owner only) |

### Likes
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | \`/api/posts/{id}/like\` | Toggle like (auth required) |
| GET | \`/api/posts/{id}/likers\` | Get users who liked |

### Comments
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | \`/api/posts/{id}/comments\` | Get post comments |
| POST | \`/api/posts/{id}/comments\` | Add comment (auth required) |
| PUT | \`/api/comments/{id}\` | Update comment (owner only) |
| DELETE | \`/api/comments/{id}\` | Delete comment |

### Users
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | \`/api/users/{username}\` | Get user profile |
| GET | \`/api/users/{username}/posts\` | Get user posts |
| GET | \`/api/users/{username}/followers\` | Get followers |
| GET | \`/api/users/{username}/following\` | Get following |
| POST | \`/api/users/{id}/follow\` | Follow user |
| DELETE | \`/api/users/{id}/follow\` | Unfollow user |
| GET | \`/api/search/users?q=\` | Search users |

## 🎨 UI Features

- Responsive design (mobile & desktop)
- Instagram-inspired gradient theme
- Double-tap to like
- Modal-based interactions
- Real-time UI updates
- Loading states and animations

## 📝 License

MIT License

---

Built with ❤️ using Laravel & Alpine.js
