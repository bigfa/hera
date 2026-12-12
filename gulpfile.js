'use strict';

const gulp = require('gulp');
const uglify = require('gulp-uglify');
const plumber = require('gulp-plumber');
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');
const cssnano = require('cssnano');
const sass = require('gulp-sass')(require('sass'));
const rename = require('gulp-rename');
const ts = require('gulp-typescript');

function css() {
    return gulp
        .src('./scss/app.scss')
        .pipe(plumber())
        .pipe(
            sass({
                outputStyle: 'compressed',
                silenceDeprecations: ['legacy-js-api', 'import'],
            })
        )
        .pipe(rename('misc.css'))
        .pipe(postcss([autoprefixer(), cssnano()]))
        .pipe(gulp.dest('./build/css/'));
}

function images() {
    return gulp.src('./images/*.{png,jpg,gif,svg}').pipe(gulp.dest('./build/images/'));
}

function fonts() {
    return gulp.src('./fonts/*').pipe(gulp.dest('./build/fonts/'));
}

function settingCSS() {
    return gulp
        .src('./scss/setting.scss')
        .pipe(plumber())
        .pipe(
            sass({
                outputStyle: 'compressed',
                allowEmpty: true,
                silenceDeprecations: ['legacy-js-api', 'import'],
            })
        )
        .pipe(postcss([autoprefixer(), cssnano()]))
        .pipe(gulp.dest('./build/css/'));
}

function typescripts() {
    return gulp
        .src([
            './ts/app.ts',
            './ts/modules/zoom.ts',
            './ts/modules/action.ts',
            './ts/modules/comment.ts',
            './ts/modules/scroll.ts',
        ])
        .pipe(plumber())
        .pipe(
            ts({
                noImplicitAny: true,
                outFile: 'misc.js',
                target: 'es5',
                lib: ['dom', 'es2015'],
            })
        )
        .pipe(uglify())
        .pipe(gulp.dest('./build/js/'));
}

function setting() {
    return gulp
        .src(['./ts/setting.ts'])
        .pipe(plumber())
        .pipe(
            ts({
                noImplicitAny: true,
                outFile: 'setting.js',
                target: 'es5',
                lib: ['dom', 'es2015'],
            })
        )
        .pipe(uglify())
        .pipe(rename({ suffix: '.min' }))
        .pipe(gulp.dest('./build/js/'));
}

function watchFiles() {
    gulp.watch(
        [
            './scss/app.scss',
            './scss/components/*',
            './scss/base/*',
            './scss/templates/*',
            './scss/utilities/*',
        ],
        gulp.series(css)
    );
    gulp.watch(['./scss/setting.scss'], gulp.series(settingCSS));
    gulp.watch(['./ts/app.ts', './ts/modules/*'], gulp.series(typescripts));
    gulp.watch(['./ts/setting.ts'], gulp.series(setting));
}

const watch = gulp.parallel(watchFiles);
const build = gulp.parallel(css, setting, images, fonts, typescripts, settingCSS);
const dev = gulp.series(build, watch);

exports.setting = setting;
exports.css = css;
exports.settingCSS = settingCSS;
exports.typescripts = typescripts;
exports.build = build;
exports.watch = watch;
exports.dev = dev;
exports.default = dev;
