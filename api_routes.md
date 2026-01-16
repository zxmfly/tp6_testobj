# API路由说明和测试用例

## 一、公共路由（无需认证）
  GET /api/                      - API模块访问成功
  GET /api/index                 - API模块访问成功
  GET /api/info                  - API信息

# 测试API模块访问
curl -X GET http://localhost:8000/api/index

# 测试API信息
curl -X GET http://localhost:8000/api/info

## 二、登录验证路由（无需认证）
  POST /api/auth/login           - 用户登录
  POST /api/auth/refresh         - 刷新Token
  POST /api/auth/logout          - 用户退出

# 用户登录
curl -X POST http://localhost:8000/api/auth/login -H "Content-Type: application/json" -d '{"username":"admin","password":"admin123"}'

# 刷新Token
curl -X POST http://localhost:8000/api/auth/refresh -H "Content-Type: application/json" -d '{"refresh_token":"your_refresh_token"}'

# 用户退出
curl -X POST http://localhost:8000/api/auth/logout -H "Content-Type: application/json" -H "Authorization: Bearer your_token"

## 三、用户管理路由（需要认证）
  GET /api/auth/me               - 获取当前登录用户信息
  GET /api/user                  - 获取用户信息
  POST /api/user/update          - 更新用户信息
  POST /api/user/change-password - 修改密码

# 获取当前登录用户信息
curl -X GET http://localhost:8000/api/auth/me -H "Authorization: Bearer your_token"

# 获取用户信息
curl -X GET http://localhost:8000/api/user -H "Authorization: Bearer your_token"

# 更新用户信息
curl -X POST http://localhost:8000/api/user/update -H "Content-Type: application/json" -H "Authorization: Bearer your_token" -d '{"nickname":"新昵称","email":"new@example.com","phone":"13800138000"}'

# 修改密码
curl -X POST http://localhost:8000/api/user/change-password -H "Content-Type: application/json" -H "Authorization: Bearer your_token" -d '{"old_password":"admin123","new_password":"newpassword"}'
