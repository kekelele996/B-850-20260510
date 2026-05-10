# Vibe Messageboard (React + PHP + PostgreSQL)

这是一个基于 React, PHP, 和 PostgreSQL 构建的现代化留言板系统，完全使用 Docker 进行容器化部署。

## 技术栈

- **Frontend**: React 18, Vite, TypeScript, TailwindCSS v3, Radix UI, Sonner
- **Backend**: PHP 8.2, Apache, JWT Auth
- **架构**: MVC 架构 + Eloquent ORM
- **Database**: PostgreSQL 16
- **Infrastructure**: Docker, Docker Compose

## 🏗 架构设计

- **MVC 架构**: 采用 Model-View-Controller 分层架构
  - **Model 层**: 使用 Eloquent ORM 进行数据访问，封装业务逻辑
  - **Controller 层**: 处理 HTTP 请求，调用 Model 层方法，返回响应
  - **View 层**: React 前端组件负责 UI 渲染

- **ORM 数据访问**: 使用 Eloquent ORM 管理数据库操作
  - 严禁拼接原始 SQL 字符串
  - 所有数据库操作通过 Eloquent Model 进行
  - 支持关联查询、数据验证、类型转换等特性

## 快速启动 (How to Run)

本项目支持一键启动：

```bash
docker compose up --build -d
```

启动后，访问以下地址：

- **Frontend (应用主页)**: [http://localhost:850](http://localhost:850)
- **Backend (API)**: [http://localhost:8080](http://localhost:8080)
- **Database**: `localhost:5433`

## 最近优化 (Recent Updates)

- **UI 布局优化**: 修复了页面内容不足一屏时出现多余滚动条的问题，采用了更加现代化的 Flex 布局确保页面在各种内容长度下都能完美呈现。
- **长文本处理**: 针对留言内容过长或包含长连续字符的情况，增加了自动换行处理 (`break-words`)，确保留言板布局稳定。
- **安全性与稳定性**: 更新了后端依赖并修复了 Composer 构建时的安全审计拦截问题，确保 Docker 镜像能够平滑构建。

## 功能验证 (Verification)

1. **注册用户**: 访问 `http://localhost:850/register` 注册一个新账户。
2. **发布留言**: 注册成功并登录后，在首页发布一条留言。
3. **查看列表**: 刷新页面或新开窗口，确认留言已显示。
4. **长留言测试**: 输入一段非常长的文字或者连续无空格的字符，确认系统能够正常换行显示。
5. **删除留言**: 只能删除自己发布的留言（点击垃圾桶图标）。
6. **响应式自测**: 缩小浏览器窗口，确认页面布局能够自适应且无异常滚动条。
7. **注销**: 点击顶部导航栏的 "退出登录" 按钮。

## 目录结构

```
vibe-react-php-postgres-messageboard/
├── backend/                  # PHP 后端代码
│   ├── public/              # 入口文件
│   ├── src/                 # 源代码
│   │   ├── Config/          # 配置文件（数据库、Eloquent）
│   │   ├── Controllers/     # 控制器层（处理请求逻辑）
│   │   ├── Models/          # 模型层（业务逻辑封装）
│   │   │   └── Eloquent/   # Eloquent ORM 模型
│   │   ├── Middleware/      # 中间件（认证、授权等）
│   │   └── Utils/           # 工具类
│   ├── vendor/              # Composer 依赖
│   ├── composer.json        # PHP 依赖管理
│   └── Dockerfile
├── frontend/                # React 前端代码
│   ├── src/
│   │   ├── components/      # 公共组件
│   │   ├── pages/           # 页面
│   │   ├── contexts/        # Context API
│   │   ├── services/        # API调用
│   │   └── lib/             # 工具函数
│   ├── Dockerfile
│   └── package.json
├── database/                # 数据库
│   └── init.sql             # 初始化脚本
├── docker-compose.yml
└── README.md
```
