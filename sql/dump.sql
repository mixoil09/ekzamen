-- РЁР°Р±Р»РѕРЅ РґР»СЏ СЃРѕР·РґР°РЅРёСЏ Р‘Р”
-- РЎС‚СѓРґРµРЅС‚ РґРѕР»Р¶РµРЅ Р·Р°РїРѕР»РЅРёС‚СЊ СЃРѕРіР»Р°СЃРЅРѕ СЃРІРѕРµРјСѓ РІР°СЂРёР°РЅС‚Сѓ

CREATE DATABASE IF NOT EXISTS your_database_name 
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE your_database_name;

-- РџСЂРёРјРµСЂ С‚Р°Р±Р»РёС†С‹ (СЃС‚СѓРґРµРЅС‚ Р·Р°РјРµРЅСЏРµС‚ РЅР° СЃРІРѕСЋ СЃС‚СЂСѓРєС‚СѓСЂСѓ)
CREATE TABLE IF NOT EXISTS example (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
ame VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
