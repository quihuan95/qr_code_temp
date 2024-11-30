mysqlUser="cmt"
mysqlPassword="mysql12345"
mysqlHost="db"
DB="qrcode2024_local"
credentialsFile="/mysql-credentials.cnf"
DIGITALOCEAN_SPACE="hbg/backups/qr.websitehoinghi.com"    # Tên bucket và thư mục trên DigitalOcean Spaces
DO_SPACES_ENDPOINT="https://sgp1.digitaloceanspaces.com"  # Thay 'sgp1' thành khu vực của bạn

/usr/bin/docker-compose exec -T db bash -c "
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
/usr/bin/docker-compose exec -T db /usr/bin/mysqldump --defaults-extra-file="${credentialsFile}" --no-tablespaces --databases ${DB} | gzip > ${FILEPATH}

# Upload backup lên DigitalOcean Spaces
echo "`date +%Y-%m-%d_%H:%M:%S` :: Uploading ${FILEPATH} to DigitalOcean Spaces"
aws s3 cp ${FILEPATH} s3://${DIGITALOCEAN_SPACE}/${DB}-${DATESTAMP}.sql.gz --endpoint-url=${DO_SPACES_ENDPOINT}

#backup with normal sql
#/usr/local/bin/docker-compose exec -T mysql /usr/bin/mysqldump --defaults-extra-file="${credentialsFile}" --databases ${DB} > ${FILEPATH}
echo "`date +%Y-%m-%d_%H:%M:%S` :: Finish backup"

# Xóa các file backup trên DigitalOcean Spaces đã quá $DAYS_KEEP ngày
echo "`date +%Y-%m-%d_%H:%M:%S` :: Đang xóa các file backup trên DigitalOcean Spaces quá $DAYS_KEEP ngày."
aws s3 ls s3://${DIGITALOCEAN_SPACE}/ --endpoint-url=${DO_SPACES_ENDPOINT} | while read -r line; do
    # Lấy ngày và tên file
    fileDate=$(echo $line | awk '{print $1}')
    fileName=$(echo $line | awk '{print $4}')

    # Tính số ngày từ ngày backup đến hiện tại
    fileDateSec=$(date -d $fileDate +%s)
    currentDateSec=$(date +%s)
    fileAge=$(( (currentDateSec - fileDateSec) / 86400 ))

    # Xóa file nếu quá $DAYS_KEEP ngày
    if [ $fileAge -gt $DAYS_KEEP ]; then
        echo "Deleting s3://${DIGITALOCEAN_SPACE}/${fileName} (age: $fileAge days)"
        aws s3 rm s3://${DIGITALOCEAN_SPACE}/${fileName} --endpoint-url=${DO_SPACES_ENDPOINT}
    fi
done