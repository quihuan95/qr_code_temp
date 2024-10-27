mysqlUser="cmt"
mysqlPassword="mysql12345"
mysqlHost="db"
DB="qrcode2024_local"
credentialsFile="/mysql-credentials.cnf"

/usr/local/bin/docker-compose exec -T mysql bash -c "
echo '[client]' > ${credentialsFile} \
&& echo 'user=${mysqlUser}' >> ${credentialsFile} \
&& echo 'password=${mysqlPassword}' >> ${credentialsFile} \
&& echo 'host=${mysqlHost}' >> ${credentialsFile} \
&& echo '`date +%Y-%m-%d_%H:%M:%S` :: create credential file finish' \
"

BACKUP_DIR="./backup"
DATESTAMP=$(date +%Y-%m-%d_%H:%M:%S)
# remove backups older than $DAYS_KEEP
DAYS_KEEP=7
find ${BACKUP_DIR}* -mtime +$DAYS_KEEP -exec rm -f {} \; 2> /dev/null
# create backups securely
umask 006
FILEPATH="${BACKUP_DIR}/${DB}-${DATESTAMP}.sql.gz"
echo "`date +%Y-%m-%d_%H:%M:%S` :: backup to ${FILEPATH}"

#backup with gzip
/usr/local/bin/docker-compose exec -T mysql /usr/bin/mysqldump --defaults-extra-file="${credentialsFile}" --databases ${DB} | gzip > ${FILEPATH}

#backup with normal sql
#/usr/local/bin/docker-compose exec -T mysql /usr/bin/mysqldump --defaults-extra-file="${credentialsFile}" --databases ${DB} > ${FILEPATH}
echo "`date +%Y-%m-%d_%H:%M:%S` :: Finish backup"