官網
https://www.yiiframework.com/doc/guide/2.0/zh-cn/start-installation

建立專案
composer create-project --prefer-dist yiisoft/yii2-app-basic <專案名稱>
啟動伺服器
php yii serve

## Model 建立指令
```bash
php yii gii/model --tableName=your_table_name --modelClass=YourModel
```

## 視圖模板位置
類似 Laravel Blade 的模板在 `views/` 目錄下：
- `views/layouts/` - 佈局檔案
- `views/site/` - 控制器對應的視圖
- 副檔名為 `.php`

## Controller 建立
```bash
php yii gii/controller --controllerClass=app\\controllers\\YourController
```

## Route 設置
在 `config/web.php` 的 `urlManager` 組件中：
```php
'urlManager' => [
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'rules' => [
        'your-route' => 'controller/action',
    ],
],
```

## 環境設定

### 方式一：直接在 config/db.php 設定（不安全）
```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=your_db',
    'username' => 'root',
    'password' => 'your_password',
    'charset' => 'utf8',
];
```

### 方式二：使用環境變數（推薦）

#### 步驟 1: 安裝 dotenv 套件
```bash
composer require vlucas/phpdotenv
```

#### 步驟 2: 修改入口檔案載入 .env
在 `web/index.php` 和 `yii` 檔案中添加：
```php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
```

#### 步驟 3: 修改 config/db.php 使用環境變數
```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_DATABASE'],
    'username' => $_ENV['DB_USERNAME'],
    'password' => $_ENV['DB_PASSWORD'],
    'charset' => 'utf8',
];
```

#### 步驟 4: 建立 .env 檔案
```env
DB_HOST=127.0.0.1:3306
DB_DATABASE=yii2basic
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### 步驟 5: 安全設定
- 將 `.env` 加入 `.gitignore`
- 建立 `.env.example` 作為範例檔案

**注意**: dotenv 載入後可用 `$_ENV['變數名']` 或 `getenv('變數名')` 讀取

注意：需要先確認 Gii 模組已啟用（在 `config/web.php` 中）才能使用生成指令。

## 留言板功能實作完成
建立了一個完整的 CRUD 留言板系統：

### 資料表結構 (comments)
- id (主鍵)
- name (姓名)
- email (電子郵件)  
- content (留言內容)
- created_at (建立時間)
- updated_at (更新時間)

### 功能特色
- ✅ 新增留言
- ✅ 讀取單一留言
- ✅ 讀取多筆留言 (含分頁功能)
- ✅ 更新留言
- ✅ 刪除留言
- ✅ 響應式設計 (使用 Bootstrap)
- ✅ 表單驗證

### 檔案結構
- `migrations/m240825_000000_create_comments_table.php` - 資料表遷移檔
- `models/Comment.php` - 留言 Model
- `controllers/CommentController.php` - 留言控制器
- `views/comment/` - 視圖檔案
  - `index.php` - 留言列表 (含分頁)
  - `view.php` - 留言詳情
  - `create.php` - 新增留言
  - `update.php` - 編輯留言
  - `_form.php` - 表單元件

### 路由設定
在 `config/web.php` 中已設定：
- `/comments` - 留言列表
- `/comment/create` - 新增留言
- `/comment/{id}` - 檢視留言
- `/comment/{id}/edit` - 編輯留言

### 使用方法
1. 確認資料庫連線設定正確 (`config/db.php`)
2. 執行遷移建立資料表: `php yii migrate`
3. 啟動服務器: `php yii serve`
4. 訪問 `http://localhost:8080/comments`

### 常見問題解決
**錯誤**: `Table 'yii2basic.comments' doesn't exist`
**解決**: 執行 `php yii migrate` 建立資料表

**錯誤**: 資料庫連線失敗
**解決**: 檢查 `config/db.php` 中的資料庫設定是否正確

## Yii Model 與 Laravel 的差異說明

### 基本結構差異

#### Yii Model (ActiveRecord)
```php
class Comment extends ActiveRecord
{
    // 指定資料表名稱
    public static function tableName()
    {
        return 'comments';
    }
    
    // 驗證規則 (類似 Laravel 的 validation rules)
    public function rules()
    {
        return [
            [['name', 'email', 'content'], 'required'],
            [['content'], 'string'],
            [['name', 'email'], 'string', 'max' => 255],
            [['email'], 'email'],
        ];
    }
    
    // 屬性標籤 (用於表單顯示)
    public function attributeLabels()
    {
        return [
            'name' => '姓名',
            'email' => '電子郵件',
            'content' => '留言內容',
        ];
    }
}
```

#### Laravel Model (Eloquent)
```php
class Comment extends Model
{
    // 資料表名稱自動推斷或手動指定
    protected $table = 'comments';
    
    // 可批量賦值的屬性
    protected $fillable = ['name', 'email', 'content'];
    
    // 驗證規則通常寫在 Controller 或 FormRequest 中
    public static function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required|string',
        ];
    }
}
```

### 主要差異對比

| 功能 | Yii ActiveRecord | Laravel Eloquent |
|------|-----------------|------------------|
| **繼承類別** | `yii\db\ActiveRecord` | `Illuminate\Database\Eloquent\Model` |
| **資料表命名** | `tableName()` 方法 | `$table` 屬性或自動推斷 |
| **驗證規則** | `rules()` 方法在 Model 中 | 通常在 Controller 或 FormRequest |
| **屬性標籤** | `attributeLabels()` 方法 | 無內建，需自行實作 |
| **批量賦值** | 透過 `rules()` 控制 | `$fillable` 或 `$guarded` 屬性 |
| **時間戳記** | 手動設定或資料庫預設值 | `$timestamps = true` 自動管理 |

### Yii 獨有特色

1. **內建驗證**: Model 直接包含驗證邏輯
2. **屬性標籤**: 方便表單顯示多語言標籤
3. **場景驗證**: 可針對不同情境設定不同驗證規則
4. **關聯查詢**: 使用 `with()` 方法預載入關聯

### 常用 Yii Model 方法

```php
// 建立新記錄
$comment = new Comment();
$comment->name = 'John';
$comment->save();

// 查詢記錄
$comments = Comment::find()->all();
$comment = Comment::findOne($id);

// 條件查詢
$comments = Comment::find()
    ->where(['name' => 'John'])
    ->orderBy('created_at DESC')
    ->all();

// 分頁查詢
$query = Comment::find();
$pagination = new Pagination(['totalCount' => $query->count()]);
$comments = $query->offset($pagination->offset)
    ->limit($pagination->limit)
    ->all();
```

