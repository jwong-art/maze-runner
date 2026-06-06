# 迷宫寻路

一个轻量的单文件 PHP 迷宫小游戏。

## 当前版本

`0.6.0`

## 本地运行

```bash
php -S 127.0.0.1:8080
```

然后打开：

```text
http://127.0.0.1:8080/
```

## 版本管理

项目使用 Git 标签和语义化版本管理。

版本号格式：

```text
主版本.功能版本.修复版本
```

- `主版本`：大改版、玩法或结构明显变化时增加。
- `功能版本`：新增功能时增加。
- `修复版本`：只修 bug 或做小优化时增加。

每次发布新版本时：

1. 更新 `VERSION`。
2. 更新 `index.php` 里的版本号。
3. 在 `CHANGELOG.md` 里写清楚版本说明。
4. 提交 Git commit。
5. 创建 Git tag，例如 `v0.0.1`。

## 回滚

查看某个旧版本：

```bash
git checkout v0.0.1
```

回到最新开发分支：

```bash
git checkout main
```

如果要把当前分支内容回滚到某个已发布版本：

```bash
git restore --source v0.0.1 -- .
git commit -m "Rollback to v0.0.1"
```

## 版本说明

详见 `CHANGELOG.md`。
