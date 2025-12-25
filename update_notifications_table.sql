-- تحديث جدول الإشعارات لإضافة عمود link إذا لم يكن موجوداً

USE protrack_db;

-- التحقق من وجود عمود link
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'protrack_db' 
    AND TABLE_NAME = 'notifications' 
    AND COLUMN_NAME = 'link'
);

-- إضافة العمود إذا لم يكن موجوداً
SET @query = IF(@col_exists = 0,
    'ALTER TABLE notifications ADD COLUMN link VARCHAR(255) AFTER message',
    'SELECT "عمود link موجود بالفعل" AS status'
);

PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- عرض هيكل الجدول النهائي
DESCRIBE notifications;

-- عرض عدد الإشعارات الموجودة
SELECT COUNT(*) AS total_notifications FROM notifications;

SELECT '✅ تم تحديث جدول notifications بنجاح!' AS result;
