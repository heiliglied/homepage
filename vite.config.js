import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
				'resources/js/vue/auth/register.js',
				'resources/js/vue/auth/login.js',
				'resources/js/vue/auth/identify.js',
				'resources/js/vue/auth/findPassword.js',
				'resources/js/vue/auth/findId.js',
				'resources/js/vue/jstester/view.js',
				'resources/js/vue/my/view.js',
				'resources/js/vue/board/list.js',
				'resources/js/vue/board/write.js',
				'resources/js/vue/board/view.js',
            ],
            refresh: true,
        }),
        vue(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
