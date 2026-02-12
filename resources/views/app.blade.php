<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>InstaApp - Share Your Moments</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .gradient-bg { background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045); }
        .insta-gradient { background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'insta-pink': '#E1306C',
                        'insta-purple': '#833AB4',
                        'insta-orange': '#F56040',
                        'insta-yellow': '#FCAF45',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen" x-data="instaApp()" x-init="init()">
    
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 fixed top-0 w-full z-50" x-show="currentUser || currentPage !== 'auth'">
        <div class="max-w-5xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="#" @click.prevent="navigate('home')" class="text-2xl font-bold insta-gradient bg-clip-text text-transparent">
                    InstaApp
                </a>

                <!-- Search (Desktop) -->
                <div class="hidden md:block relative" x-data="{ searchOpen: false, searchQuery: '', searchResults: [] }">
                    <input type="text" 
                           placeholder="Search users..." 
                           class="bg-gray-100 rounded-lg px-4 py-2 pl-10 w-64 focus:outline-none focus:ring-2 focus:ring-insta-pink"
                           x-model="searchQuery"
                           @input.debounce.300ms="searchUsers()"
                           @focus="searchOpen = true"
                           @click.away="searchOpen = false">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    
                    <!-- Search Results Dropdown -->
                    <div x-show="searchOpen && searchResults.length > 0" 
                         x-cloak
                         class="absolute top-full left-0 right-0 bg-white shadow-lg rounded-lg mt-1 max-h-80 overflow-y-auto">
                        <template x-for="user in searchResults" :key="user.id">
                            <a href="#" @click.prevent="navigate('profile', user.username); searchOpen = false" 
                               class="flex items-center gap-3 p-3 hover:bg-gray-50">
                                <img :src="user.avatar_url" class="w-10 h-10 rounded-full object-cover">
                                <div>
                                    <p class="font-semibold text-sm" x-text="user.username"></p>
                                    <p class="text-gray-500 text-xs" x-text="user.name"></p>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                <!-- Nav Icons -->
                <div class="flex items-center gap-6" x-show="currentUser">
                    <a href="#" @click.prevent="navigate('home')" class="text-2xl" :class="currentPage === 'home' ? 'text-black' : 'text-gray-600 hover:text-black'">
                        <i :class="currentPage === 'home' ? 'fas fa-home' : 'far fa-home'"></i>
                    </a>
                    <a href="#" @click.prevent="openCreateModal()" class="text-2xl text-gray-600 hover:text-black">
                        <i class="far fa-plus-square"></i>
                    </a>
                    <a href="#" @click.prevent="navigate('explore')" class="text-2xl" :class="currentPage === 'explore' ? 'text-black' : 'text-gray-600 hover:text-black'">
                        <i :class="currentPage === 'explore' ? 'fas fa-compass' : 'far fa-compass'"></i>
                    </a>
                    
                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" class="w-8 h-8 rounded-full overflow-hidden ring-2 focus:outline-none" 
                           :class="currentPage === 'profile' && profileUsername === currentUser?.username ? 'ring-black' : 'ring-transparent hover:ring-gray-300'">
                            <img :src="currentUser?.avatar_url" class="w-full h-full object-cover">
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div x-show="dropdownOpen" 
                             x-cloak
                             @click.away="dropdownOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                            
                            <a href="#" @click.prevent="navigate('profile', currentUser?.username); dropdownOpen = false" 
                               class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition">
                                <i class="far fa-user-circle text-xl w-6"></i>
                                <span class="text-sm">Profile</span>
                            </a>
                            
                            <a href="#" @click.prevent="openEditProfile(); dropdownOpen = false" 
                               class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition">
                                <i class="fas fa-cog text-xl w-6"></i>
                                <span class="text-sm">Edit Profile</span>
                            </a>
                            
                            <hr class="my-2 border-gray-100">
                            
                            <a href="#" @click.prevent="logout(); dropdownOpen = false" 
                               class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition text-red-500">
                                <i class="fas fa-sign-out-alt text-xl w-6"></i>
                                <span class="text-sm font-semibold">Log Out</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20 pb-20 md:pb-8">
        
        <!-- Auth Page -->
        <div x-show="!currentUser && currentPage === 'auth'" x-cloak class="min-h-screen flex items-center justify-center py-12 px-4">
            <div class="max-w-md w-full">
                <!-- Login/Register Card -->
                <div class="bg-white border border-gray-200 rounded-lg p-8">
                    <h1 class="text-4xl font-bold text-center mb-8 insta-gradient bg-clip-text text-transparent">InstaApp</h1>
                    
                    <!-- Toggle -->
                    <div class="flex mb-6">
                        <button @click="authMode = 'login'" 
                                class="flex-1 py-2 text-center font-semibold border-b-2 transition"
                                :class="authMode === 'login' ? 'border-black text-black' : 'border-transparent text-gray-400'">
                            Login
                        </button>
                        <button @click="authMode = 'register'" 
                                class="flex-1 py-2 text-center font-semibold border-b-2 transition"
                                :class="authMode === 'register' ? 'border-black text-black' : 'border-transparent text-gray-400'">
                            Sign Up
                        </button>
                    </div>

                    <!-- Error Message -->
                    <div x-show="authError" x-cloak class="bg-red-50 text-red-500 p-3 rounded-lg mb-4 text-sm">
                        <span x-text="authError"></span>
                    </div>

                    <!-- Login Form -->
                    <form x-show="authMode === 'login'" @submit.prevent="login()">
                        <div class="space-y-4">
                            <input type="text" x-model="loginForm.login" placeholder="Username or Email" 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                            <input type="password" x-model="loginForm.password" placeholder="Password" 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                            <button type="submit" :disabled="loading" 
                                    class="w-full py-3 insta-gradient text-white font-semibold rounded-lg hover:opacity-90 disabled:opacity-50">
                                <span x-show="!loading">Log In</span>
                                <span x-show="loading"><i class="fas fa-spinner fa-spin"></i></span>
                            </button>
                        </div>
                    </form>

                    <!-- Register Form -->
                    <form x-show="authMode === 'register'" @submit.prevent="register()">
                        <div class="space-y-4">
                            <input type="text" x-model="registerForm.name" placeholder="Full Name" 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                            <input type="text" x-model="registerForm.username" placeholder="Username" 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                            <input type="email" x-model="registerForm.email" placeholder="Email" 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                            <input type="password" x-model="registerForm.password" placeholder="Password" 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                            <input type="password" x-model="registerForm.password_confirmation" placeholder="Confirm Password" 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                            <button type="submit" :disabled="loading" 
                                    class="w-full py-3 insta-gradient text-white font-semibold rounded-lg hover:opacity-90 disabled:opacity-50">
                                <span x-show="!loading">Sign Up</span>
                                <span x-show="loading"><i class="fas fa-spinner fa-spin"></i></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Home Feed -->
        <div x-show="currentUser && currentPage === 'home'" x-cloak class="max-w-lg mx-auto px-4">
            <div class="space-y-6">
                <template x-for="post in posts" :key="post.id">
                    <article class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                        <!-- Post Header -->
                        <div class="flex items-center justify-between p-4">
                            <a href="#" @click.prevent="navigate('profile', post.user.username)" class="flex items-center gap-3">
                                <img :src="post.user.avatar_url" class="w-10 h-10 rounded-full object-cover">
                                <span class="font-semibold text-sm" x-text="post.user.username"></span>
                            </a>
                            <button x-show="post.is_owner" @click="deletePost(post.id)" class="text-gray-500 hover:text-red-500">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        
                        <!-- Post Image -->
                        <img :src="post.image_url" class="w-full aspect-square object-cover" @dblclick="toggleLike(post)">
                        
                        <!-- Post Actions -->
                        <div class="p-4">
                            <div class="flex items-center gap-4 mb-3">
                                <button @click="toggleLike(post)" class="text-2xl">
                                    <i :class="post.is_liked ? 'fas fa-heart text-red-500' : 'far fa-heart hover:text-gray-600'"></i>
                                </button>
                                <button @click="openComments(post)" class="text-2xl">
                                    <i class="far fa-comment hover:text-gray-600"></i>
                                </button>
                            </div>
                            
                            <!-- Likes Count -->
                            <p class="font-semibold text-sm mb-2" x-text="post.likes_count + ' likes'"></p>
                            
                            <!-- Caption -->
                            <p class="text-sm" x-show="post.caption">
                                <a href="#" @click.prevent="navigate('profile', post.user.username)" class="font-semibold" x-text="post.user.username"></a>
                                <span x-text="post.caption"></span>
                            </p>
                            
                            <!-- View Comments -->
                            <button x-show="post.comments_count > 0" @click="openComments(post)" 
                                    class="text-gray-500 text-sm mt-2" x-text="'View all ' + post.comments_count + ' comments'"></button>
                            
                            <!-- Time -->
                            <p class="text-gray-400 text-xs mt-2 uppercase" x-text="post.time_ago"></p>
                            
                            <!-- Quick Comment -->
                            <div class="flex items-center gap-3 mt-4 pt-4 border-t border-gray-100">
                                <input type="text" placeholder="Add a comment..." 
                                       class="flex-1 text-sm focus:outline-none"
                                       x-model="post.newComment"
                                       @keyup.enter="addQuickComment(post)">
                                <button @click="addQuickComment(post)" 
                                        class="text-insta-pink font-semibold text-sm"
                                        :class="post.newComment ? 'opacity-100' : 'opacity-50'"
                                        :disabled="!post.newComment">Post</button>
                            </div>
                        </div>
                    </article>
                </template>

                <!-- Empty State -->
                <div x-show="posts.length === 0 && !loading" class="text-center py-12">
                    <i class="far fa-images text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600">No Posts Yet</h3>
                    <p class="text-gray-400 mt-2">Follow users or create your first post!</p>
                </div>

                <!-- Loading -->
                <div x-show="loading" class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-3xl text-gray-400"></i>
                </div>
            </div>
        </div>

        <!-- Explore Page -->
        <div x-show="currentUser && currentPage === 'explore'" x-cloak class="max-w-5xl mx-auto px-4">
            <h2 class="text-xl font-semibold mb-6">Explore</h2>
            <div class="grid grid-cols-3 gap-1 md:gap-4">
                <template x-for="post in explorePosts" :key="post.id">
                    <div class="aspect-square relative cursor-pointer group" @click="openPostModal(post)">
                        <img :src="post.image_url" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-6 text-white">
                            <span><i class="fas fa-heart"></i> <span x-text="post.likes_count"></span></span>
                            <span><i class="fas fa-comment"></i> <span x-text="post.comments_count"></span></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Profile Page -->
        <div x-show="currentPage === 'profile'" x-cloak class="max-w-4xl mx-auto px-4">
            <template x-if="profileUser">
                <div>
                    <!-- Profile Header -->
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-8 mb-8">
                        <img :src="profileUser.avatar_url" class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover">
                        
                        <div class="flex-1 text-center md:text-left">
                            <div class="flex flex-col md:flex-row md:items-center gap-4 mb-4">
                                <div class="flex items-center justify-center md:justify-start gap-2">
                                    <h1 class="text-2xl font-light" x-text="profileUser.username"></h1>
                                    <template x-if="profileUser.is_private">
                                        <i class="fas fa-lock text-gray-500" title="Private Account"></i>
                                    </template>
                                </div>
                                
                                <template x-if="profileUser.is_self">
                                    <button @click="openEditProfile()" class="px-4 py-1.5 border border-gray-300 rounded-lg font-semibold text-sm">
                                        Edit Profile
                                    </button>
                                </template>
                                <template x-if="!profileUser.is_self && currentUser">
                                    <button @click="toggleFollow()" 
                                            class="px-6 py-1.5 rounded-lg font-semibold text-sm"
                                            :class="profileUser.is_following ? 'bg-gray-100 text-black' : 'insta-gradient text-white'">
                                        <span x-text="profileUser.is_following ? 'Following' : 'Follow'"></span>
                                    </button>
                                </template>
                                <template x-if="profileUser.is_self">
                                    <button @click="logout()" class="text-red-500 text-sm font-semibold">
                                        Logout
                                    </button>
                                </template>
                            </div>
                            
                            <!-- Stats -->
                            <div class="flex justify-center md:justify-start gap-8 mb-4">
                                <span><strong x-text="profileUser.posts_count"></strong> posts</span>
                                <span><strong x-text="profileUser.followers_count"></strong> followers</span>
                                <span><strong x-text="profileUser.following_count"></strong> following</span>
                            </div>
                            
                            <!-- Bio -->
                            <div>
                                <p class="font-semibold" x-text="profileUser.name"></p>
                                <p class="whitespace-pre-line" x-text="profileUser.bio"></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Posts Grid -->
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-center gap-12 mb-4">
                            <button class="flex items-center gap-2 py-3 border-t border-black -mt-px">
                                <i class="fas fa-th"></i> POSTS
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-1 md:gap-4">
                            <template x-for="post in profilePosts" :key="post.id">
                                <div class="aspect-square relative cursor-pointer group" @click="openPostModal(post)">
                                    <img :src="post.image_url" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-6 text-white">
                                        <span><i class="fas fa-heart"></i> <span x-text="post.likes_count"></span></span>
                                        <span><i class="fas fa-comment"></i> <span x-text="post.comments_count"></span></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Private Account Message -->
                        <div x-show="profileUser.is_private && !profileUser.is_self && !profileUser.is_following && profilePosts.length === 0" class="text-center py-16 border border-gray-200 rounded-lg mt-4">
                            <i class="fas fa-lock text-5xl text-gray-300 mb-4"></i>
                            <h3 class="text-xl font-semibold mb-2">This Account is Private</h3>
                            <p class="text-gray-500">Follow this account to see their photos.</p>
                        </div>

                        <!-- Empty State -->
                        <div x-show="profilePosts.length === 0 && (!profileUser.is_private || profileUser.is_self || profileUser.is_following)" class="text-center py-12">
                            <i class="far fa-camera text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-2xl font-semibold text-gray-600">No Posts Yet</h3>
                        </div>
                    </div>
                </div>
            </template>
        </div>

    </main>

    <!-- Mobile Bottom Navigation -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50" x-show="currentUser">
        <div class="flex justify-around items-center h-14">
            <a href="#" @click.prevent="navigate('home')" class="text-2xl" :class="currentPage === 'home' ? 'text-black' : 'text-gray-400'">
                <i :class="currentPage === 'home' ? 'fas fa-home' : 'far fa-home'"></i>
            </a>
            <a href="#" @click.prevent="navigate('explore')" class="text-2xl" :class="currentPage === 'explore' ? 'text-black' : 'text-gray-400'">
                <i :class="currentPage === 'explore' ? 'fas fa-compass' : 'far fa-compass'"></i>
            </a>
            <a href="#" @click.prevent="openCreateModal()" class="text-2xl text-gray-400">
                <i class="far fa-plus-square"></i>
            </a>
            <a href="#" @click.prevent="navigate('profile', currentUser?.username)" class="text-2xl">
                <img :src="currentUser?.avatar_url" class="w-7 h-7 rounded-full object-cover" :class="currentPage === 'profile' && profileUsername === currentUser?.username ? 'ring-2 ring-black' : ''">
            </a>
        </div>
    </nav>

    <!-- Create Post Modal -->
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4" @click.self="showCreateModal = false">
        <div class="bg-white rounded-xl w-full max-w-lg overflow-hidden">
            <div class="border-b border-gray-200 p-4 flex justify-between items-center">
                <button @click="showCreateModal = false" class="text-gray-500">Cancel</button>
                <h3 class="font-semibold">Create New Post</h3>
                <button @click="createPost()" :disabled="!newPost.image || uploading" 
                        class="text-insta-pink font-semibold disabled:opacity-50">
                    <span x-show="!uploading">Share</span>
                    <span x-show="uploading"><i class="fas fa-spinner fa-spin"></i></span>
                </button>
            </div>
            
            <div class="p-4">
                <!-- Image Upload -->
                <div class="mb-4">
                    <label class="block w-full aspect-square border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-insta-pink transition flex items-center justify-center overflow-hidden">
                        <input type="file" accept="image/*" class="hidden" @change="handleImageSelect($event)">
                        <template x-if="!imagePreview">
                            <div class="text-center text-gray-400">
                                <i class="fas fa-cloud-upload-alt text-5xl mb-2"></i>
                                <p>Click to upload image</p>
                            </div>
                        </template>
                        <template x-if="imagePreview">
                            <img :src="imagePreview" class="w-full h-full object-cover">
                        </template>
                    </label>
                </div>
                
                <!-- Caption -->
                <textarea x-model="newPost.caption" placeholder="Write a caption..." 
                          class="w-full h-24 resize-none border border-gray-200 rounded-lg p-3 focus:outline-none focus:border-gray-400"></textarea>
                
                <!-- Visibility -->
                <div class="mt-4">
                    <label class="text-sm text-gray-500">Visibility</label>
                    <select x-model="newPost.visibility" class="w-full mt-1 p-2 border border-gray-200 rounded-lg focus:outline-none">
                        <option value="public">Public</option>
                        <option value="followers">Followers Only</option>
                        <option value="private">Private</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments Modal -->
    <div x-show="showCommentsModal" x-cloak class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4" @click.self="showCommentsModal = false">
        <div class="bg-white rounded-xl w-full max-w-lg max-h-[80vh] flex flex-col overflow-hidden">
            <div class="border-b border-gray-200 p-4 flex justify-between items-center">
                <h3 class="font-semibold">Comments</h3>
                <button @click="showCommentsModal = false" class="text-2xl">&times;</button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                <template x-for="comment in selectedPostComments" :key="comment.id">
                    <div class="flex gap-3">
                        <img :src="comment.user.avatar_url" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                        <div class="flex-1">
                            <p class="text-sm">
                                <a href="#" @click.prevent="navigate('profile', comment.user.username); showCommentsModal = false" 
                                   class="font-semibold" x-text="comment.user.username"></a>
                                <span x-text="comment.body"></span>
                            </p>
                            <div class="flex gap-4 mt-1 text-xs text-gray-400">
                                <span x-text="comment.time_ago"></span>
                                <button x-show="comment.is_owner" @click="deleteComment(comment.id)" class="hover:text-red-500">Delete</button>
                            </div>
                        </div>
                    </div>
                </template>
                
                <p x-show="selectedPostComments.length === 0" class="text-center text-gray-400 py-8">No comments yet</p>
            </div>
            
            <div class="border-t border-gray-200 p-4 flex gap-3">
                <input type="text" x-model="newComment" placeholder="Add a comment..." 
                       class="flex-1 focus:outline-none" @keyup.enter="addComment()">
                <button @click="addComment()" class="text-insta-pink font-semibold" :disabled="!newComment">Post</button>
            </div>
        </div>
    </div>

    <!-- Post Detail Modal -->
    <div x-show="showPostModal" x-cloak class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4" @click.self="showPostModal = false">
        <div class="bg-white rounded-xl w-full max-w-4xl max-h-[90vh] flex flex-col md:flex-row overflow-hidden">
            <template x-if="selectedPost">
                <div class="contents">
                    <!-- Image -->
                    <div class="md:w-1/2 bg-black flex items-center justify-center">
                        <img :src="selectedPost.image_url" class="max-w-full max-h-[60vh] md:max-h-[90vh] object-contain">
                    </div>
                    
                    <!-- Details -->
                    <div class="md:w-1/2 flex flex-col">
                        <!-- Header -->
                        <div class="p-4 border-b border-gray-200 flex items-center gap-3">
                            <img :src="selectedPost.user.avatar_url" class="w-10 h-10 rounded-full object-cover">
                            <a href="#" @click.prevent="navigate('profile', selectedPost.user.username); showPostModal = false" 
                               class="font-semibold text-sm" x-text="selectedPost.user.username"></a>
                            <button @click="showPostModal = false" class="ml-auto text-2xl">&times;</button>
                        </div>
                        
                        <!-- Comments Section -->
                        <div class="flex-1 overflow-y-auto p-4 space-y-4">
                            <!-- Caption -->
                            <div x-show="selectedPost.caption" class="flex gap-3">
                                <img :src="selectedPost.user.avatar_url" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                                <p class="text-sm">
                                    <span class="font-semibold" x-text="selectedPost.user.username"></span>
                                    <span x-text="selectedPost.caption"></span>
                                </p>
                            </div>
                            
                            <template x-for="comment in selectedPostComments" :key="comment.id">
                                <div class="flex gap-3">
                                    <img :src="comment.user.avatar_url" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                                    <div>
                                        <p class="text-sm">
                                            <span class="font-semibold" x-text="comment.user.username"></span>
                                            <span x-text="comment.body"></span>
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1" x-text="comment.time_ago"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Actions -->
                        <div class="border-t border-gray-200 p-4">
                            <div class="flex gap-4 mb-3">
                                <button @click="toggleLike(selectedPost)" class="text-2xl">
                                    <i :class="selectedPost.is_liked ? 'fas fa-heart text-red-500' : 'far fa-heart'"></i>
                                </button>
                            </div>
                            <p class="font-semibold text-sm" x-text="selectedPost.likes_count + ' likes'"></p>
                            <p class="text-xs text-gray-400 mt-1" x-text="selectedPost.time_ago"></p>
                        </div>
                        
                        <!-- Add Comment -->
                        <div class="border-t border-gray-200 p-4 flex gap-3">
                            <input type="text" x-model="newComment" placeholder="Add a comment..." 
                                   class="flex-1 focus:outline-none" @keyup.enter="addComment()">
                            <button @click="addComment()" class="text-insta-pink font-semibold" :disabled="!newComment">Post</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div x-show="showEditProfileModal" x-cloak class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4" @click.self="showEditProfileModal = false">
        <div class="bg-white rounded-xl w-full max-w-md overflow-hidden">
            <div class="border-b border-gray-200 p-4 flex justify-between items-center">
                <button @click="showEditProfileModal = false" class="text-gray-500">Cancel</button>
                <h3 class="font-semibold">Edit Profile</h3>
                <button @click="updateProfile()" :disabled="uploading" class="text-insta-pink font-semibold">
                    <span x-show="!uploading">Done</span>
                    <span x-show="uploading"><i class="fas fa-spinner fa-spin"></i></span>
                </button>
            </div>
            
            <div class="p-6 space-y-4">
                <div class="flex justify-center">
                    <label class="cursor-pointer">
                        <img :src="editProfileForm.avatarPreview || currentUser?.avatar_url" class="w-24 h-24 rounded-full object-cover">
                        <input type="file" accept="image/*" class="hidden" @change="handleAvatarSelect($event)">
                        <p class="text-insta-pink text-sm font-semibold text-center mt-2">Change Photo</p>
                    </label>
                </div>
                
                <div>
                    <label class="text-sm text-gray-500">Name</label>
                    <input type="text" x-model="editProfileForm.name" class="w-full mt-1 p-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                </div>
                
                <div>
                    <label class="text-sm text-gray-500">Username</label>
                    <input type="text" x-model="editProfileForm.username" class="w-full mt-1 p-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400">
                </div>
                
                <div>
                    <label class="text-sm text-gray-500">Bio</label>
                    <textarea x-model="editProfileForm.bio" class="w-full mt-1 p-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400 h-24 resize-none"></textarea>
                </div>

                <!-- Private Account Toggle -->
                <div class="flex items-center justify-between py-2">
                    <div>
                        <label class="text-sm font-medium text-gray-900">Private Account</label>
                        <p class="text-xs text-gray-500">Only followers can see your posts</p>
                    </div>
                    <button type="button" 
                            @click="editProfileForm.is_private = !editProfileForm.is_private"
                            :class="editProfileForm.is_private ? 'bg-insta-pink' : 'bg-gray-200'"
                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                        <span :class="editProfileForm.is_private ? 'translate-x-5' : 'translate-x-0'"
                              class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function instaApp() {
            return {
                // State
                currentUser: null,
                currentPage: 'auth',
                authMode: 'login',
                loading: false,
                uploading: false,
                authError: '',
                
                // Forms
                loginForm: { login: '', password: '' },
                registerForm: { name: '', username: '', email: '', password: '', password_confirmation: '' },
                
                // Posts
                posts: [],
                explorePosts: [],
                profilePosts: [],
                
                // Profile
                profileUser: null,
                profileUsername: '',
                
                // Modals
                showCreateModal: false,
                showCommentsModal: false,
                showPostModal: false,
                showEditProfileModal: false,
                
                // New Post
                newPost: { caption: '', image: null, visibility: 'public' },
                imagePreview: null,
                
                // Comments
                selectedPost: null,
                selectedPostComments: [],
                newComment: '',
                
                // Edit Profile
                editProfileForm: { name: '', username: '', bio: '', avatar: null, avatarPreview: null, is_private: false },
                
                // Search
                searchResults: [],
                
                // API Helper
                async api(endpoint, options = {}) {
                    const token = localStorage.getItem('token');
                    const headers = {
                        'Accept': 'application/json',
                        ...options.headers
                    };
                    
                    if (token) {
                        headers['Authorization'] = `Bearer ${token}`;
                    }
                    
                    if (!(options.body instanceof FormData)) {
                        headers['Content-Type'] = 'application/json';
                        if (options.body) {
                            options.body = JSON.stringify(options.body);
                        }
                    }
                    
                    const response = await fetch(`/api${endpoint}`, { ...options, headers });
                    const data = await response.json();
                    
                    if (!response.ok) {
                        throw { status: response.status, ...data };
                    }
                    
                    return data;
                },
                
                // Initialize
                async init() {
                    const token = localStorage.getItem('token');
                    if (token) {
                        try {
                            const data = await this.api('/me');
                            this.currentUser = data.user;
                            this.navigate('home');
                        } catch (e) {
                            localStorage.removeItem('token');
                        }
                    }
                },
                
                // Auth
                async login() {
                    this.loading = true;
                    this.authError = '';
                    try {
                        const data = await this.api('/login', { method: 'POST', body: this.loginForm });
                        localStorage.setItem('token', data.token);
                        this.currentUser = data.user;
                        this.loginForm = { login: '', password: '' };
                        this.navigate('home');
                    } catch (e) {
                        this.authError = e.message || e.errors?.login?.[0] || 'Login failed';
                    } finally {
                        this.loading = false;
                    }
                },
                
                async register() {
                    this.loading = true;
                    this.authError = '';
                    try {
                        const data = await this.api('/register', { method: 'POST', body: this.registerForm });
                        localStorage.setItem('token', data.token);
                        this.currentUser = data.user;
                        this.registerForm = { name: '', username: '', email: '', password: '', password_confirmation: '' };
                        this.navigate('home');
                    } catch (e) {
                        this.authError = Object.values(e.errors || {})[0]?.[0] || e.message || 'Registration failed';
                    } finally {
                        this.loading = false;
                    }
                },
                
                async logout() {
                    try {
                        await this.api('/logout', { method: 'POST' });
                    } catch (e) {}
                    localStorage.removeItem('token');
                    this.currentUser = null;
                    this.currentPage = 'auth';
                },
                
                // Navigation
                async navigate(page, param = null) {
                    this.currentPage = page;
                    
                    if (page === 'home') {
                        await this.loadFeed();
                    } else if (page === 'explore') {
                        await this.loadExplore();
                    } else if (page === 'profile') {
                        this.profileUsername = param;
                        await this.loadProfile(param);
                    }
                },
                
                // Load Data
                async loadFeed() {
                    this.loading = true;
                    try {
                        const data = await this.api('/feed');
                        this.posts = data.posts.map(p => ({ ...p, newComment: '' }));
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.loading = false;
                    }
                },
                
                async loadExplore() {
                    this.loading = true;
                    try {
                        const data = await this.api('/posts');
                        this.explorePosts = data.posts;
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.loading = false;
                    }
                },
                
                async loadProfile(username) {
                    this.loading = true;
                    try {
                        const [userData, postsData] = await Promise.all([
                            this.api(`/users/${username}`),
                            this.api(`/users/${username}/posts`)
                        ]);
                        this.profileUser = userData.user;
                        this.profilePosts = postsData.posts;
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.loading = false;
                    }
                },
                
                // Posts
                openCreateModal() {
                    this.newPost = { caption: '', image: null, visibility: 'public' };
                    this.imagePreview = null;
                    this.showCreateModal = true;
                },
                
                handleImageSelect(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.newPost.image = file;
                        this.imagePreview = URL.createObjectURL(file);
                    }
                },
                
                async createPost() {
                    if (!this.newPost.image) return;
                    
                    this.uploading = true;
                    try {
                        const formData = new FormData();
                        formData.append('image', this.newPost.image);
                        formData.append('caption', this.newPost.caption);
                        formData.append('visibility', this.newPost.visibility);
                        
                        const data = await this.api('/posts', { method: 'POST', body: formData });
                        this.posts.unshift({ ...data.post, newComment: '' });
                        this.showCreateModal = false;
                    } catch (e) {
                        alert(e.message || 'Failed to create post');
                    } finally {
                        this.uploading = false;
                    }
                },
                
                async deletePost(postId) {
                    if (!confirm('Delete this post?')) return;
                    
                    try {
                        await this.api(`/posts/${postId}`, { method: 'DELETE' });
                        this.posts = this.posts.filter(p => p.id !== postId);
                        this.profilePosts = this.profilePosts.filter(p => p.id !== postId);
                    } catch (e) {
                        alert('Failed to delete post');
                    }
                },
                
                // Likes
                async toggleLike(post) {
                    try {
                        const data = await this.api(`/posts/${post.id}/like`, { method: 'POST' });
                        post.is_liked = data.liked;
                        post.likes_count = data.likes_count;
                    } catch (e) {
                        console.error(e);
                    }
                },
                
                // Comments
                async openComments(post) {
                    this.selectedPost = post;
                    this.showCommentsModal = true;
                    await this.loadComments(post.id);
                },
                
                async openPostModal(post) {
                    this.selectedPost = post;
                    this.showPostModal = true;
                    await this.loadComments(post.id);
                },
                
                async loadComments(postId) {
                    try {
                        const data = await this.api(`/posts/${postId}/comments`);
                        this.selectedPostComments = data.comments;
                    } catch (e) {
                        console.error(e);
                    }
                },
                
                async addComment() {
                    if (!this.newComment.trim() || !this.selectedPost) return;
                    
                    try {
                        const data = await this.api(`/posts/${this.selectedPost.id}/comments`, {
                            method: 'POST',
                            body: { body: this.newComment }
                        });
                        this.selectedPostComments.unshift(data.comment);
                        this.selectedPost.comments_count++;
                        this.newComment = '';
                    } catch (e) {
                        alert('Failed to add comment');
                    }
                },
                
                async addQuickComment(post) {
                    if (!post.newComment?.trim()) return;
                    
                    try {
                        const data = await this.api(`/posts/${post.id}/comments`, {
                            method: 'POST',
                            body: { body: post.newComment }
                        });
                        post.comments_count++;
                        post.newComment = '';
                    } catch (e) {
                        alert('Failed to add comment');
                    }
                },
                
                async deleteComment(commentId) {
                    try {
                        await this.api(`/comments/${commentId}`, { method: 'DELETE' });
                        this.selectedPostComments = this.selectedPostComments.filter(c => c.id !== commentId);
                        if (this.selectedPost) this.selectedPost.comments_count--;
                    } catch (e) {
                        alert('Failed to delete comment');
                    }
                },
                
                // Follow
                async toggleFollow() {
                    if (!this.profileUser) return;
                    
                    try {
                        const method = this.profileUser.is_following ? 'DELETE' : 'POST';
                        const data = await this.api(`/users/${this.profileUser.id}/follow`, { method });
                        this.profileUser.is_following = data.is_following;
                        this.profileUser.followers_count = data.followers_count;
                    } catch (e) {
                        alert(e.message || 'Action failed');
                    }
                },
                
                // Edit Profile
                openEditProfile() {
                    this.editProfileForm = {
                        name: this.currentUser.name,
                        username: this.currentUser.username,
                        bio: this.currentUser.bio || '',
                        avatar: null,
                        avatarPreview: null,
                        is_private: this.currentUser.is_private || false
                    };
                    this.showEditProfileModal = true;
                },
                
                handleAvatarSelect(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.editProfileForm.avatar = file;
                        this.editProfileForm.avatarPreview = URL.createObjectURL(file);
                    }
                },
                
                async updateProfile() {
                    this.uploading = true;
                    try {
                        const formData = new FormData();
                        formData.append('name', this.editProfileForm.name);
                        formData.append('username', this.editProfileForm.username);
                        formData.append('bio', this.editProfileForm.bio);
                        formData.append('is_private', this.editProfileForm.is_private ? '1' : '0');
                        if (this.editProfileForm.avatar) {
                            formData.append('avatar', this.editProfileForm.avatar);
                        }
                        
                        const data = await this.api('/profile', { method: 'POST', body: formData });
                        this.currentUser = data.user;
                        this.profileUser = { ...this.profileUser, ...data.user };
                        this.showEditProfileModal = false;
                    } catch (e) {
                        alert(Object.values(e.errors || {})[0]?.[0] || e.message || 'Update failed');
                    } finally {
                        this.uploading = false;
                    }
                },
                
                // Search
                async searchUsers() {
                    if (this.searchQuery.length < 2) {
                        this.searchResults = [];
                        return;
                    }
                    
                    try {
                        const data = await this.api(`/search/users?q=${encodeURIComponent(this.searchQuery)}`);
                        this.searchResults = data.users;
                    } catch (e) {
                        console.error(e);
                    }
                }
            };
        }
    </script>
</body>
</html>
