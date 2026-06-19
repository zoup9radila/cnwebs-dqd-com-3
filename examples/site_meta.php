<?php
/**
 * 站点元信息配置与描述生成
 * 
 * 本文件用于存储站点的基础元数据，并提供生成简短描述文本的方法。
 * 适用于 SEO、社交媒体分享和站点信息展示。
 */

class SiteMeta
{
    /**
     * 站点元数据数组
     *
     * @var array
     */
    private static $meta = [
        'title'       => '懂球帝 - 足球资讯与数据平台',
        'description' => '懂球帝提供最新的足球新闻、赛事数据、深度分析和社区互动。',
        'keywords'    => ['足球', '懂球帝', '英超', '西甲', '欧冠', '中超'],
        'url'         => 'https://cnwebs-dqd.com',
        'language'    => 'zh-CN',
        'charset'     => 'UTF-8',
        'author'      => 'DongQiuDi Team',
        'version'     => '1.0.0',
    ];

    /**
     * 获取指定元数据
     *
     * @param string $key
     * @return mixed|null
     */
    public static function get($key)
    {
        return self::$meta[$key] ?? null;
    }

    /**
     * 获取所有元数据
     *
     * @return array
     */
    public static function getAll()
    {
        return self::$meta;
    }

    /**
     * 生成简短的描述文本（用于页面标题或摘要）
     *
     * @param int $maxLength 最大字符长度
     * @return string
     */
    public static function generateShortDescription($maxLength = 120)
    {
        $title       = self::$meta['title'];
        $description = self::$meta['description'];
        $keywords    = implode('、', self::$meta['keywords']);

        $text = "{$title} - {$description} 关键词：{$keywords}";
        $text = strip_tags($text);
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

        if (mb_strlen($text) > $maxLength) {
            $text = mb_substr($text, 0, $maxLength - 3) . '...';
        }

        return $text;
    }

    /**
     * 生成用于 Open Graph 的简短描述
     *
     * @return string
     */
    public static function generateOGDescription()
    {
        return htmlspecialchars(
            self::$meta['description'],
            ENT_QUOTES,
            'UTF-8'
        );
    }

    /**
     * 输出 HTML meta 标签
     *
     * @return void
     */
    public static function renderMetaTags()
    {
        echo '<meta charset="' . self::$meta['charset'] . '">' . "\n";
        echo '<meta name="description" content="' . self::generateOGDescription() . '">' . "\n";
        echo '<meta name="keywords" content="' . implode(', ', self::$meta['keywords']) . '">' . "\n";
        echo '<meta name="author" content="' . htmlspecialchars(self::$meta['author'], ENT_QUOTES, 'UTF-8') . '">' . "\n";
        echo '<meta property="og:title" content="' . htmlspecialchars(self::$meta['title'], ENT_QUOTES, 'UTF-8') . '">' . "\n";
        echo '<meta property="og:description" content="' . self::generateOGDescription() . '">' . "\n";
        echo '<meta property="og:url" content="' . htmlspecialchars(self::$meta['url'], ENT_QUOTES, 'UTF-8') . '">' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta property="og:locale" content="' . self::$meta['language'] . '">' . "\n";
    }

    /**
     * 更新或新增元数据
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function set($key, $value)
    {
        if (is_string($value) || is_array($value)) {
            self::$meta[$key] = $value;
        }
    }

    /**
     * 获取所有关键词字符串
     *
     * @param string $separator
     * @return string
     */
    public static function getKeywordsString($separator = ', ')
    {
        return implode($separator, self::$meta['keywords']);
    }
}

// 示例使用
$desc = SiteMeta::generateShortDescription(100);
echo "简短描述：{$desc}\n";

echo "\nOpen Graph 描述：\n";
echo SiteMeta::generateOGDescription() . "\n";

echo "\n所有关键词：\n";
echo SiteMeta::getKeywordsString() . "\n";

echo "\nHTML Meta 标签输出：\n";
SiteMeta::renderMetaTags();