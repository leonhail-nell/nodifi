import { SvgIcon } from "@mui/material";
import { ReactNode } from "react";

export interface StyledSidebarNavigationProps {
  pattern?: string;
  width: number;
  gradient?: {
    from: string;
    to: string;
  };
}

export interface StyledSidebarNavigationItemProps {
  currentPage?: string;
  route?: string;
}

export interface StyledSidebarNavigationIconButtonProps {
  isLargeOrLarger?: boolean;
}

export interface NavigationProps {
  logos: {
    small: { light: string; dark: string };
    large: { light: string; dark: string };
    crmLogo?: string;
  };
  pattern?: string;
  items: NavigationItem[];
  footer?: ReactNode;
  showMenuIcon?: boolean;
  backNavigationLabel?: string;
  onBackNavigation?: () => void;
  onLogout: () => void;
  gradient?: {
    to: string;
    from: string;
  };
}

export type NavigationItem = {
  route: string;
  label: string;
  icon: typeof SvgIcon;
  externalHref?: string;
};
