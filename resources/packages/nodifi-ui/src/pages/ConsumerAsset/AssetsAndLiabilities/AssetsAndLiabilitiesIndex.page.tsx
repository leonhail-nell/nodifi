import { Typography } from '@mui/material';

export interface AssetsAndLiabilitiesIndexProps {
  household?: boolean;
}

export const AssetsAndLiabilitiesIndex = ({ household = false }: AssetsAndLiabilitiesIndexProps) => {
  return <Typography>Assets and Liabilities index page content {household}</Typography>;
};
