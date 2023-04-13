# AWS Access

Access to servers in the AWS environment is by SSH key authentication via the Bastion server only.

## Generating an SSH key

As our application and database servers are not publicly accessible, they may only be accessed remotely via a [Bastion host](https://aws.amazon.com/quickstart/architecture/linux-bastion/).

There are a number of steps required.

First of all, an SSH key is required. You may use your default one - typically stored in `~/.ssh/id_rsa` - however, it is generally recommended to use a key specifically for this purpose such that it can be rotated if necessary.

```shell
ssh-keygen -t ed25519 -C <your-email> -f ~/.ssh/deploy
```

This will generate a new SSH key with the Ed25519 public-key algorithm, using `<your-email>` as the comment, and saves it to `~/.ssh/deploy{.pub}`.

The public key should be provided on request to be configured on hosts before proceeding.

## Configuration

As you must connect through a Bastion host to access the private hosts, you need to use agent forwarding. Below is a sample configuration you may put in your `~/.ssh/config` file.

```bash
#
# AWS environment
#
Host *.nodifi-anchorbuild.com
    IdentityFile ~/.ssh/deploy
    User deploy

# Configure SSH to use agent forwarding via the jump (Bastion) host for
# all subdomains of nodifi-anchorbuild.com, except the Bastion host.
Host !bastion.access.nodifi-anchorbuild.com *.nodifi-anchorbuild.com
    ForwardAgent yes
    ProxyJump basion.access.nodifi-anchorbuild.com

# Alias group for AWS hosts 
Host *.aws.*
    # Force SSH to resolve the actual host when using host aliases
    CanonicalizeHostname yes

#
# Staging
#
Host stg.aws.primary1
    HostName primary1.stg.nodifi-anchorbuild.com

Host stg.aws.proxy1
    HostName proxy1.stg.nodifi-anchorbuild.com

Host stg.aws.admin1
    HostName admin1.stg.nodifi-anchorbuild.com

#
# Production
#
Host prod.aws.primary1
    HostName primary1.prod.nodifi-anchorbuild.com

Host prod.aws.primary2
    HostName primary2.prod.nodifi-anchorbuild.com

Host prod.aws.proxy1
    HostName proxy1.prod.nodifi-anchorbuild.com

Host prod.aws.proxy2
    HostName proxy2.prod.nodifi-anchorbuild.com

Host prod.aws.admin1
    HostName admin1.prod.nodifi-anchorbuild.com
```

By configuring aliases in this manner, you can `ssh <env>.aws.<host>` in a simpler and more consistent way, without the need to remember the full host names.

## MySQL

MySQL can be accessed locally in your client of choice, so long as it supports connecting via SSH.

You will need to configure the connection to connect to the relevant production or staging host, then use the relevant credentials in that applicable server's `.my.cnf` file to connect to the MySQL server. to connect to the MySQL server.

Alternatively, you may connect to MySQL directly via the command line on the remote server.

```shell
scl enable rh-mysql57 -- mysql --defaults-file=.my.cnf.{primary,proxy}
```
