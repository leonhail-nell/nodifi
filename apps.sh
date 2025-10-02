#!/bin/bash

# 🚀 Nodifi Applications PM2 Startup Script
# This script helps you start frontend applications in PM2

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[0;33m'
BLUE='\033[0;34m'
PURPLE='\033[0;35m'
CYAN='\033[0;36m'
NC='\033[0m'

ROCKET="🚀"
COMPUTER="💻"
CHECK="✅"
CROSS="❌"
GEAR="⚙️"
EYES="👀"
FIRE="🔥"
SPARKLES="✨"
SPAGHETTI="🍝"

clear

echo -e "${BLUE}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${NC}"
echo -e "${BLUE}${ROCKET}                 NODIFI APP LAUNCHER          ${ROCKET}${NC}"
echo -e "${BLUE}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${SPARKLES}${NC}"
echo ""

check_pm2() {
    if ! command -v pm2 &> /dev/null; then
        echo -e "${RED}${CROSS} PM2 is not installed. Please install it first:${NC}"
        echo -e "${YELLOW}npm install -g pm2${NC}"
        exit 1
    fi
}

is_app_running() {
    local app_name=$1
    pm2 list | grep -q "$app_name"
}

open_browser() {
    local url=$1
    echo -e "${BLUE}${ROCKET} Opening ${url} in browser...${NC}"
    
    # Add a small delay to ensure the app has time to start
    sleep 3
    
    # Cross-platform browser opening
    if command -v open &> /dev/null; then
        # macOS
        open "$url"
    elif command -v xdg-open &> /dev/null; then
        # Linux
        xdg-open "$url"
    elif command -v start &> /dev/null; then
        # Windows
        start "$url"
    else
        echo -e "${YELLOW}${EYES} Could not open browser automatically. Please visit: ${url}${NC}"
    fi
}

start_app() {
    local app_name=$1
    local command=$2
    local display_name=$3
    local emoji=$4
    local url=$5

    stop_all_apps

    echo -e "${CYAN}${GEAR} Starting ${display_name}...${NC}"

    if is_app_running "$app_name"; then
        echo -e "${YELLOW}${EYES} ${display_name} is already running. Restarting...${NC}"
        pm2 restart "$app_name"
    else
        pm2 start --name "$app_name" "$command"
    fi

    if [ $? -eq 0 ]; then
        echo -e "${GREEN}${CHECK} ${emoji} ${display_name} started successfully!${NC}"
        if [ -n "$url" ]; then
            open_browser "$url"
        fi
    else
        echo -e "${RED}${CROSS} Failed to start ${display_name}${NC}"
    fi
    echo ""
}

show_status() {
    echo -e "${PURPLE}${EYES} Current PM2 Status:${NC}"
    echo ""
    pm2 list
    echo ""
}

stop_all_apps() {
    echo -e "${YELLOW}${GEAR} Stopping all Nodifi applications...${NC}"

    local apps=("NodifiPortal" "NodifiAFX" "NodifiCustomerPortal" "NodifiIntroducerPortal" "NodifiInertia")

    for app in "${apps[@]}"; do
        if is_app_running "$app"; then
            echo -e "${CYAN}Stopping $app...${NC}"
            pm2 delete "$app"
        fi
    done

    echo -e "${GREEN}${CHECK} All applications stopped!${NC}"
    echo ""
}

check_pm2

while true; do
    echo -e "${BLUE}${COMPUTER} Select an application to start:${NC}"
    echo ""
    echo -e "${GREEN}1)${NC} ${FIRE} Nodifi Portal"
    echo -e "${GREEN}2)${NC} ${ROCKET} Asset Finance Exchange (AFX)"
    echo -e "${GREEN}3)${NC} ${SPARKLES} Customer Portal"
    echo -e "${GREEN}4)${NC} ${GEAR} Introducer Portal"
    echo -e "${GREEN}5)${NC} ${COMPUTER} Nodifi Inertia"
    echo ""
    echo -e "${CYAN}6)${NC} ${ROCKET} Rebuild in Go"
    echo -e "${YELLOW}7)${NC} ${EYES} Show PM2 status"
    echo -e "${RED}8)${NC} ${CROSS} Stop all applications"
    echo -e "${PURPLE}9)${NC} ${SPARKLES} Exit"
    echo ""
    echo -n -e "${BLUE}Enter your choice (1-9): ${NC}"

    read choice
    echo ""

    case $choice in
        1)
            start_app "NodifiPortal" "bun run app:nodifi-portal" "Nodifi Portal" "${FIRE}" "https://nodifi-portal.test"
            ;;
        2)
            start_app "NodifiAFX" "bun run app:asset-finance-exchange" "Asset Finance Exchange" "${ROCKET}" "https://asset-finance-exchange.test"
            ;;
        3)
            start_app "NodifiCustomerPortal" "bun run app:customer-portal" "Customer Portal" "${SPARKLES}" "https://portal.customer.test"
            ;;
        4)
            start_app "NodifiIntroducerPortal" "bun run app:introducer-portal" "Introducer Portal" "${GEAR}" "https://portal.introducer.test"
            ;;
        5)
            start_app "NodifiInertia" "bun run app:inertia" "Nodifi Inertia" "${COMPUTER}" "https://nodifi.nodifi-inertia.test"
            ;;
        6)
            echo -e "${FIRE}${ROCKET} Rebuilding Backend in GO! ${ROCKET}${FIRE}"
            echo -e "${YELLOW}This will take a few minutes...${NC}"
            echo -ne "${YELLOW}Building... "
            sleep 1
            echo -e ""
            echo -ne "█░░░░░░░░░ 10%\r"
            sleep 1
            echo -ne "██░░░░░░░░ 20%\r"
            sleep 1
            echo -ne "████░░░░░░ 40%\r"
            sleep 1
            echo -ne "█████░░░░░ 50%\r"
            sleep 1
            echo -ne "██████░░░░ 60%\r"
            sleep 1
            echo -ne "████████░░ 80%\r"
            sleep 2
            echo -e ""
            echo -e ""
            echo -e "${RED} Error! ${CROSS}${NC}"
            echo -e "${YELLOW} Unable to decipher backend code. ${SPAGHETTI}${NC}"
            ;;
        7)
            show_status
            ;;
        8)
            stop_all_apps
            ;;
        9)
            echo -e "${PURPLE}${SPARKLES} Thanks for using Nodifi App Launcher! ${SPARKLES}${NC}"
            echo -e "${BLUE}${ROCKET} Happy coding! ${ROCKET}${NC}"
            exit 0
            ;;
        *)
            echo -e "${RED}${CROSS} Invalid option. Please choose 1-9.${NC}"
            echo ""
            ;;
    esac

    echo ""
    exit 0
done

