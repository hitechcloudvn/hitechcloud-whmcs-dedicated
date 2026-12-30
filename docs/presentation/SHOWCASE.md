<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Dedicated Server for WHMCS"></p>

# HiTechCloud Dedicated Server for WHMCS: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Dedicated Server from HiTechCloud as a WHMCS product: order, renewal and customer controls.

Download: [PowerPoint](hitechcloud-whmcs-dedicated-en.pptx) · [PDF](hitechcloud-whmcs-dedicated-en.pdf)

## Physical servers, sold like any other plan

| Before | With this project |
| --- | --- |
| Physical server orders are retyped by hand into the supplier portal | CreateAccount places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry pays the same invoice and never orders twice |
| A power cycle needs a ticket and a technician | Power, reinstall, rescue and PDU ports on the service page |

## What the WHMCS module does

<img src="images/features-en.png" alt="Order on payment; Power and PDU ports; Reinstall and rescue; Renewal and upgrade; Suspend with power off; Admin service tab">

## From paid invoice to a physical server

<img src="images/flow-en.png" alt="Customer pays → Module orders → Invoice settled → Server handed over">

## What the zip contains and needs

| Part | What it does |
| --- | --- |
| hitechcloud_dedicated.php | WHMCS functions: create, suspend, renew, terminate, change package, client and admin areas |
| lib/DedicatedGroup.php | Actions, product keywords and service overview of this group |
| templates/clientarea.tpl | Service page the customer sees |
| hitechcloud-whmcs-core | Required addon: credentials, HTTP client on the official PHP SDK, import, daily sync |

## Install on WHMCS

1. Install and configure hitechcloud-whmcs-core
2. Unzip this module into the WHMCS root
3. Import products of this group in Addons, HiTechCloud Reseller
4. Check price and description, then unhide the products

```bash
unzip hitechcloud-whmcs-dedicated-<version>.zip \
  -d /path/to/whmcs

# Addons > HiTechCloud Reseller > Import
#   module: hitechcloud_dedicated
# optional: System Settings > Servers
#   type: hitechcloud_dedicated
#   hostname: ote.hitechcloud.vn (test)
#   password: your API token
```

## Check these before you sell

- **Core addon required.** The module does not run without hitechcloud-whmcs-core: WHMCS 8.x, PHP 8.1 to 8.4
- **Terminate is a request.** Cancellation is sent for end of period or immediately; it is reported as a request, not as a finished deletion
- **Test on OTE first.** The automated tests use WHMCS stand-ins and a mocked API. OTE simulates writes, nothing is provisioned or billed
- **Power off is optional.** With On suspend = local the machine keeps running and billing; choose poweroff to stop it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-whmcs-dedicated-en.pdf)
