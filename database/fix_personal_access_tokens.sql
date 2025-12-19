-- Drop the incorrectly created personal_access_tokens table
DROP TABLE IF EXISTS `personal_access_tokens`;

-- Also check and drop if migrations table has incorrect entry
DELETE FROM `migrations` WHERE `migration` = '2019_12_14_000001_create_personal_access_tokens_table';


