import mysql.connector
import sys

# Datos de conexión
config = {
    'host': 'zephyr.proxy.rlwy.net',
    'port': 27059,
    'user': 'root',
    'password': 'sGTKssyDNiVBJDHjZvArqIZXUHDdfeiu'
}

try:
    # Conectar a MySQL
    conexion = mysql.connector.connect(**config)
    cursor = conexion.cursor()
    
    # Leer el archivo SQL
    with open('database.sql', 'r', encoding='utf-8') as f:
        sql_content = f.read()
    
    # Ejecutar cada comando SQL
    for statement in sql_content.split(';'):
        statement = statement.strip()
        if statement:
            print(f"Ejecutando: {statement[:50]}...")
            cursor.execute(statement)
    
    conexion.commit()
    cursor.close()
    conexion.close()
    
    print("\n✅ Base de datos creada exitosamente!")
    
except Exception as e:
    print(f"❌ Error: {e}")
    sys.exit(1)
