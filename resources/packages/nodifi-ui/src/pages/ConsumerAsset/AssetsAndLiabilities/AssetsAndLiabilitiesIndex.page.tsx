import { Typography } from '@mui/material';

export interface AssetsAndLiabilitiesIndexProps {
  household?: boolean;
}

export const AssetsAndLiabilitiesIndex = ({ household = false }: AssetsAndLiabilitiesIndexProps) => {
  console.log('index for household?', household);

  return <Typography>Assets and Liabilities index page content</Typography>;
};
