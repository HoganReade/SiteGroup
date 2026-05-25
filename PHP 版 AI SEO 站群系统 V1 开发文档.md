## 项目目标
开发一套 PHP 版本站群系统，支持：
- 一个后台管理多个网站
- 多域名绑定
- 一键建站
- 多模板切换
- 文章发布
- Google SEO 友好
- 自动生成 sitemap.xml
- 自动生成 robots.txt
- 后续预留定时更新、文章库、AI 内容生成
第一版核心目标：
```text
部署后能创建网站
能配置域名、网站名称、描述、关键词
能选择模板
能发布/更新文章
前台能正常访问
SEO 基础完整

⸻

技术栈要求

后端

PHP 8.2+
Laravel 11 / Laravel 12
MySQL 8.0
Redis 预留
Laravel Queue 预留
Laravel Scheduler 预留

前端后台

Blade + Alpine.js
或
Filament Admin

第一版推荐：

Laravel + Filament + MySQL

原因：

开发快
后台 CRUD 快
权限、表单、列表、上传、菜单都现成
适合快速做第一版

⸻

系统架构

用户访问域名
      ↓
Nginx / Apache
      ↓
Laravel
      ↓
根据 Host 识别当前站点
      ↓
读取站点配置
      ↓
加载对应模板
      ↓
渲染页面 / 文章 / 分类

⸻

核心功能

1. 站点管理

后台支持：

新增站点
编辑站点
删除站点
启用/禁用站点

字段：

id
name                网站名称
domain              主域名
title               SEO 标题
description         SEO 描述
keywords            SEO 关键词
theme_key           当前模板标识
logo                Logo
status              状态
created_at
updated_at

⸻

2. 一键建站

后台填写：

域名
网站名称
SEO 标题
SEO 描述
SEO 关键词
选择模板

点击“一键建站”后自动：

创建站点记录
生成首页
生成 About 页面
生成 Contact 页面
绑定默认分类
生成 robots.txt
生成 sitemap.xml

⸻

3. 多域名识别

系统必须通过请求 Host 判断当前网站：

$host = request()->getHost();
$site = Site::where('domain', $host)
    ->where('status', 1)
    ->firstOrFail();

后续所有前台内容必须根据：

site_id

隔离。

⸻

4. 模板系统

后台支持：

添加模板
启用模板
禁用模板
切换模板

模板类型：

blog
company
b2b
landing

模板目录结构：

resources/views/themes/
├── blog-default/
│   ├── layout.blade.php
│   ├── home.blade.php
│   ├── post.blade.php
│   ├── category.blade.php
│   └── page.blade.php
│
├── company-default/
│   ├── layout.blade.php
│   ├── home.blade.php
│   ├── post.blade.php
│   ├── category.blade.php
│   └── page.blade.php

模板调用规则：

return view("themes.{$site->theme_key}.home", [
    'site' => $site,
    'posts' => $posts,
]);

每套模板必须包含：

layout.blade.php
home.blade.php
post.blade.php
category.blade.php
page.blade.php

⸻

5. 文章系统

后台支持：

新增文章
编辑文章
删除文章
发布文章
草稿文章
定时发布时间预留

字段：

id
site_id
category_id
title
slug
content
excerpt
cover_image
seo_title
seo_description
seo_keywords
status
published_at
created_at
updated_at

文章状态：

draft
published
scheduled

URL 结构：

/post/{slug}

⸻

6. 页面系统

后台支持：

首页
关于我们
联系我们
自定义页面

字段：

id
site_id
title
slug
content
page_type
seo_title
seo_description
seo_keywords
status
created_at
updated_at

URL 结构：

/{slug}

首页特殊：

/

⸻

7. 分类系统

后台支持：

新增分类
编辑分类
删除分类

字段：

id
site_id
name
slug
description
seo_title
seo_description
status
created_at
updated_at

URL 结构：

/category/{slug}

⸻

8. SEO 要求

每个站点和页面必须支持：

title
meta description
meta keywords
canonical
og:title
og:description
og:image
robots

Blade 模板中必须有：

<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<meta name="keywords" content="{{ $seoKeywords }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">

⸻

9. Sitemap 自动生成

每个站点独立 sitemap：

https://domain.com/sitemap.xml

包含：

首页
文章页
分类页
独立页面

触发更新条件：

发布文章
更新文章
删除文章
发布页面
更新页面
删除页面
更新分类

实现方式：

每次内容变动后调用 SitemapService
重新生成该站点 sitemap

文件存储：

storage/app/public/sitemaps/{site_id}/sitemap.xml

前台访问：

/sitemap.xml

⸻

10. Robots.txt

每个站点动态返回：

User-agent: *
Allow: /
Sitemap: https://当前域名/sitemap.xml

路由：

Route::get('/robots.txt', [SeoController::class, 'robots']);

⸻

数据库表设计

sites

id BIGINT PRIMARY KEY
name VARCHAR(255)
domain VARCHAR(255) UNIQUE
title VARCHAR(255)
description TEXT
keywords TEXT
theme_key VARCHAR(100)
logo VARCHAR(255)
status TINYINT DEFAULT 1
created_at TIMESTAMP
updated_at TIMESTAMP

themes

id BIGINT PRIMARY KEY
name VARCHAR(255)
theme_key VARCHAR(100) UNIQUE
type VARCHAR(50)
preview_image VARCHAR(255)
status TINYINT DEFAULT 1
created_at TIMESTAMP
updated_at TIMESTAMP

posts

id BIGINT PRIMARY KEY
site_id BIGINT
category_id BIGINT NULL
title VARCHAR(255)
slug VARCHAR(255)
content LONGTEXT
excerpt TEXT
cover_image VARCHAR(255)
seo_title VARCHAR(255)
seo_description TEXT
seo_keywords TEXT
status VARCHAR(50)
published_at TIMESTAMP NULL
created_at TIMESTAMP
updated_at TIMESTAMP

pages

id BIGINT PRIMARY KEY
site_id BIGINT
title VARCHAR(255)
slug VARCHAR(255)
content LONGTEXT
page_type VARCHAR(50)
seo_title VARCHAR(255)
seo_description TEXT
seo_keywords TEXT
status VARCHAR(50)
created_at TIMESTAMP
updated_at TIMESTAMP

categories

id BIGINT PRIMARY KEY
site_id BIGINT
name VARCHAR(255)
slug VARCHAR(255)
description TEXT
seo_title VARCHAR(255)
seo_description TEXT
status TINYINT DEFAULT 1
created_at TIMESTAMP
updated_at TIMESTAMP

⸻

Laravel 目录结构要求

app/
├── Models/
│   ├── Site.php
│   ├── Theme.php
│   ├── Post.php
│   ├── Page.php
│   └── Category.php
│
├── Http/
│   ├── Controllers/
│   │   ├── FrontendController.php
│   │   ├── SeoController.php
│   │   └── Admin/
│   │
│   └── Middleware/
│       └── ResolveSiteByHost.php
│
├── Services/
│   ├── SiteService.php
│   ├── ThemeService.php
│   └── SitemapService.php
│
resources/
├── views/
│   ├── admin/
│   └── themes/
│       ├── blog-default/
│       ├── company-default/
│       └── b2b-default/
│
routes/
├── web.php
└── admin.php

⸻

核心中间件

创建：

ResolveSiteByHost

职责：

读取当前 Host
查找对应 Site
不存在则返回 404
将当前 site 注入全局

示例：

public function handle($request, Closure $next)
{
    $host = $request->getHost();
    $site = Site::where('domain', $host)
        ->where('status', 1)
        ->first();
    if (!$site) {
        abort(404);
    }
    app()->instance('currentSite', $site);
    view()->share('site', $site);
    return $next($request);
}

⸻

前台路由

Route::middleware(['resolve.site'])->group(function () {
    Route::get('/', [FrontendController::class, 'home']);
    Route::get('/post/{slug}', [FrontendController::class, 'post']);
    Route::get('/category/{slug}', [FrontendController::class, 'category']);
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
    Route::get('/robots.txt', [SeoController::class, 'robots']);
    Route::get('/{slug}', [FrontendController::class, 'page']);
});

注意：

/{slug} 必须放最后，避免覆盖其他路由

⸻

SitemapService 要求

创建服务类：

app/Services/SitemapService.php

必须包含方法：

generateForSite(Site $site): string

生成内容：

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
</urlset>

必须包含：

首页
所有 published 文章
所有启用分类
所有 published 页面

⸻

后台管理要求

第一版推荐使用：

Filament Admin

需要创建资源：

SiteResource
ThemeResource
PostResource
PageResource
CategoryResource

后台菜单：

站点管理
模板管理
文章管理
页面管理
分类管理
SEO管理
Sitemap刷新

⸻

一键建站逻辑

创建服务：

SiteService

方法：

createSiteWithDefaults(array $data): Site

逻辑：

1. 创建站点
2. 创建默认分类 News
3. 创建首页
4. 创建 About 页面
5. 创建 Contact 页面
6. 生成 robots.txt 逻辑
7. 生成 sitemap.xml

⸻

内容更新事件

文章、页面、分类发生变化时：

自动刷新 sitemap

可使用 Laravel Observer：

PostObserver
PageObserver
CategoryObserver

Observer 触发：

app(SitemapService::class)->generateForSite($model->site);

⸻

部署要求

环境变量

APP_NAME=SiteGroup
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-main-domain.com
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=sitegroup
DB_USERNAME=sitegroup
DB_PASSWORD=password

⸻

Docker Compose

必须包含：

php-fpm
nginx
mysql
redis 预留

⸻

Nginx 要求

支持多域名
所有域名指向同一 Laravel 项目
由 Laravel 根据 Host 判断站点

Nginx 示例：

server {
    listen 80;
    server_name _;
    root /var/www/html/public;
    index index.php index.html;
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    location ~ \.php$ {
        fastcgi_pass php:9000;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}

⸻

第一版开发顺序

阶段 1：基础环境

Laravel 初始化
MySQL 连接
Filament 安装
后台登录
基础布局

阶段 2：核心数据

sites 表
themes 表
posts 表
pages 表
categories 表
模型关系

阶段 3：后台 CRUD

站点管理
模板管理
文章管理
页面管理
分类管理

阶段 4：前台展示

Host 识别站点
加载模板
首页
文章页
分类页
单页

阶段 5：SEO

meta 标签
canonical
robots.txt
sitemap.xml
内容变更自动刷新 sitemap

阶段 6：部署

Docker
Nginx
生产环境配置
多域名解析测试

⸻

V2 预留功能

后期预留：

文章库
每天定时发布
AI 自动写文章
AI 标题生成
AI SEO 描述生成
图片自动生成
内链系统
多语言
Google Index API
批量导入站点
批量导入文章
Redis 缓存
队列任务
CDN 缓存

⸻

开发验收标准

第一版必须满足：

后台可以创建网站
后台可以配置域名
后台可以配置网站名称、描述、关键词
后台可以选择模板
前台访问域名能看到对应网站
不同域名显示不同内容
后台可以发布文章
文章页可以正常访问
分类页可以正常访问
sitemap.xml 可以正常访问
robots.txt 可以正常访问
页面 meta 信息正确
Docker 可以部署运行

⸻

请按照以上要求生成完整 PHP Laravel 项目代码

要求：

代码结构清晰
注释清楚
支持后续扩展
不要过度设计
第一版以可运行为主