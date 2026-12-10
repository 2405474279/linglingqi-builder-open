# 凌凌漆构造器更新日志

当前公开稳定版为 **1.4.0**。本地候选用于隔离站测试。GitHub 正式发行、每个版本的升级步骤和兼容情况可从以下入口核对。 [正式发行历史](https://github.com/2405474279/linglingqi-builder-open/releases) · [升级与回退](docs/升级说明.md) · [版本与兼容说明](docs/版本与兼容说明.md)

## 1.4.1-rc.1 本地候选

- 接入 WordPress 7.2 原生的媒体隔离 API，沿用 WordPress 6.8／PHP 7.4 的支持下限。
- 移除编辑器打开时的全站共享类用量预取。类管理器在打开时按需查询。
- 优化空共享类统计、文档批处理和本地区块目录加载，修正 WXR 导出的可空参数声明。

候选包已在 WordPress 7.2／PHP 8.4.27 和 WordPress 6.8／PHP 7.4.33 复验，尚未作为公开 Release 发布。7.2 客户端媒体上传全流程及 Firefox／Safari 回退仍待专项验证。 [实测数据和候选包校验值](docs/WordPress7.2适配与性能.md)

## 1.4.0 稳定版

- 新增 V4 原子规格表和原子列表。列表支持有序和无序，条目设置可通过键盘打开、重排并回到触发按钮。
- 「我的区块」新增产品详情、资质与能力和询价入口三套本地预设。
- 列表弹层名称、操作与重排位置通过 Windows NVDA 和 Edge 实测。当前测试配置会重复读一次位置。

公开包已通过匿名下载校验和安装复验。原版 1.3.1 能识别更新，测试机直连下载出现超时，遇到相同情况可用已校验的 ZIP 上传覆盖。 [Release](https://github.com/2405474279/linglingqi-builder-open/releases/tag/v1.4.0) · [验收与 SHA-256](docs/1.4.0发布验收.md) · [精密泵示范](examples/b2b-precision-pump/README.md)

## 1.3.1 稳定版

- 接入 WordPress 原生更新，检查本项目的公开 GitHub 正式 Release。
- 校验资产文件名与来源，延续 WordPress 的自动更新权限设置。

[Release](https://github.com/2405474279/linglingqi-builder-open/releases/tag/v1.3.1) · [安装与升级记录](docs/升级说明.md#131-后台在线更新)

## 1.3.0 稳定版

- 新装优先 V4，可安全切换新建页偏好。
- 提供站内区块复用、原子 FAQ 和原子选项卡，保留已有经典页面。

[Release](https://github.com/2405474279/linglingqi-builder-open/releases/tag/v1.3.0) · [发布验收](docs/1.3.0发布验收.md)

## 1.1.0 稳定版

- 扩展基础和常规组件，并更新凌凌漆标志。

[Release](https://github.com/2405474279/linglingqi-builder-open/releases/tag/v1.1.0) · [升级与兼容](docs/升级说明.md#110-基础与常规组件)

## 1.0.0 稳定版

- 首次发布开源可视化编辑器，提供页面和文章的基础编辑能力。

[Release](https://github.com/2405474279/linglingqi-builder-open/releases/tag/v1.0.0) · [升级与兼容](docs/升级说明.md#100-首版)

## 历史候选记录

| 版本 | 主要变化与测试 |
| --- | --- |
| 1.4.0-rc.1 | [原子规格表、原子列表和产品预设](docs/1.4.0-rc.1验收.md) |
| 1.3.0-rc.2／rc.1 | [原子选项卡与原子 FAQ](docs/V4候选验收.md) |
| 1.2.0／rc.2／rc.1 | [V4 默认、安全切换与独立站内区块](docs/V4候选验收.md) |
