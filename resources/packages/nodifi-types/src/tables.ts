import { BoxProps } from "@mui/material";

export interface GroupItem {
  name: string;
  logo: string;
  quoteStatus?: boolean | null;
  items: {
    [key: string]: {
      label: string;
      summary: string;
    };
  };
}

export interface DataGroupProps {
  keys: string[];
  data: GroupItem[];
  filter: React.ComponentType<DataGroupFilterType>;
  isQuote?: boolean;
}

export interface DataGroupFilterType extends BoxProps {
  hiddenItems: GroupItem[];
  updatedCallback: (item: GroupItem) => void;
  showQuotedLenders?: (value: boolean) => void;
  groupData?: GroupItem[];
}
