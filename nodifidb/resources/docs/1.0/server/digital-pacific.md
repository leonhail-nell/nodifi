# Digital Pacific

This page has some notes on configurations and concerns of the Digital Pacific server solution. The server is an [Intel dedicated server](https://www.digitalpacific.com.au/dedicated/dedicated-servers/) physically located in Digital Pacific's Sydney data centre. This is not a cloud-based solution.

### Server Spec:

```bash
X-M630-1 - NA96094
CPU: 8 Core E5-2630v3 - 2.40Ghz x2
RAID Policy: Raid 1 (Recommended)
HDD Bay 1: 600GB SSD
HDD Bay 2: 600GB SSD
OS: cPanel on CentOS 7
Support: Server Management & 24x7 Support
Offsite Automated Backups (Daily): 500GB Quota (7 Day Retention)
```
##
# Server Configurations
##
Most server configurations should be resolved by either contacting Digital Pacific support, or configuring internally via WHM/cPanel. However sometimes these options are too limited for the task at hand, in which case a custom solution is required. These instances are documented below.

## Remote Database Access (Domo)

> {warning}
> **Root Access Required**
>
> This solution requires root user access to the server.

Nodifi's [Domo](https://www.domo.com/) connection requires a domo database user to have read-only access to the tenant databases, restricted to Domo's Sydney region IP. See Domo IPs list [here](https://domohelp.domo.com/hc/en-us/articles/360043630093-Whitelisting-IP-Addresses-for-Connectors-Federated-Adapters). At time of writing, Domo's Sydney IP is `52.62.103.83` so this is the IP that has been configured and will be used in the below examples.

### Update Server Firewall Whitelist

In WHM (root access) you must add the Domo's Sydney IP to the allow/ignore whitelists. You can find these by logging into WHM, searching "firewall" and selecting "ConfigServer Security and Firewall", then find the "Firewall Allow Ips" option under the "csf" tab, and the "csf.ignore - IP Blocking [Edit]" option under the "lfd" tab. Add this entry to both (this has already been done for Domo, but the same process would apply to any external SQL connection):
```bash
tcp|in|d=3306|s=52.62.103.83    # TICKET-REFERENCE (Domo - Sydney)
```
Click "Change" and select the option to **restart both csf and lfd**.

### Update the Account-Level Whitelist

Login to the `nodifidata` cPanel of the account and find the "Remote MySQL" tool. Add a record with Host e.g. "52.62.103.83" and Comment e.g. "Domo - Sydney" (just something descriptive). Again, this has already been configured for the `nodifidata` account.

### Creating the Domo User

> {warning}
> **Domo User Already Created**
>
> You shouldn't need to add the user as per this step, as the user has now been created for the domo use-case. However, if you have other external users that need to be configured, you can follow the approach given here.

The domo SQL user was created via SSHing into the server as the root user, then logging into mysql (mariadb) and creating the user (where `PASSWORD` has been substituted for the actual password, which is documented in the production credentials sheet).
```bash
# login to mysql
mysql
# create user
CREATE USER 'nodifidata_domo'@'52.62.103.83' IDENTIFIED BY 'PASSWORD';
```
### Check Privileges
To check this user and their privileges:
```bash
SHOW GRANTS FOR 'nodifidata_domo'@'52.62.103.83';
```
This will return something like this:
```bash
+---------------------------------------------------------------------------------------------------------------------------+
| Grants for nodifidata_domo@52.62.103.83                                                                                   |
+---------------------------------------------------------------------------------------------------------------------------+
| GRANT USAGE ON *.* TO `nodifidata_domo`@`52.62.103.83` IDENTIFIED BY PASSWORD '*3C692EEDB24F584680476BA5CBEA5CC637137E33' |
| GRANT SELECT ON `nodifidata_cfa20e24-0081-4f98-bbd4-39266b4cfc8a`.* TO `nodifidata_domo`@`52.62.103.83`                   |
| GRANT SELECT ON `nodifidata_20ee7f89-7c85-452e-a9e4-c695de4bcca5`.* TO `nodifidata_domo`@`52.62.103.83`                   |
| GRANT SELECT ON `nodifidata_26eed4dc-c4d5-4b8f-a522-768ed1ae2a88`.* TO `nodifidata_domo`@`52.62.103.83`                   |
| GRANT SELECT ON `nodifidata_53c74286-44fb-4819-a10e-c75ae88fd843`.* TO `nodifidata_domo`@`52.62.103.83`                   |
| GRANT SELECT ON `nodifidata_6e8b6323-381b-4dd5-becf-515ff7b91317`.* TO `nodifidata_domo`@`52.62.103.83`                   |
| GRANT SELECT ON `nodifidata_a642565e-0ec8-41e4-b149-be3b95e959e3`.* TO `nodifidata_domo`@`52.62.103.83`                   |
| GRANT SELECT ON `nodifidata_dad153dd-25b4-4161-84bf-b007046e0658`.* TO `nodifidata_domo`@`52.62.103.83`                   |
+---------------------------------------------------------------------------------------------------------------------------+
```

As evident, this user has been given the `SELECT` privilege for each tenant database. This is a read-only privilege. The Domo user only needs to read data, they do not need any other privileges, so as per the least-privilege principle, that's all we give them.

### Add Privilges

In the event a new tenant has been added, and we therefore want to give the `nodifidata_domo` user read access to the new tenant, we can do so like this (where `TENANT` is the guid for the tenant, as per the above examples):
```bash
GRANT SELECT ON `nodifidata_TENANT`.* TO 'nodifidata_domo'@'52.62.103.83';
```
**Use Backticks:** note the use of backticks to wrap the tenant database string. If you use apostrophes, you'll get a syntax error.

### Test Domo Connection
Have someone with Domo access create a new MariaDB connector account and configure the settings. If it connects, you're all set.

---

