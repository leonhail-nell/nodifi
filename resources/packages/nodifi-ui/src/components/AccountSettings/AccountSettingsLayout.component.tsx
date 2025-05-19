import { Box, Typography } from '@mui/material';
import { ReactNode } from 'react';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';

type AccountSettingsLayoutProps = {
  title: string;
  children: ReactNode;
};

export const AccountSettingsLayout = ({ title, children }: AccountSettingsLayoutProps) => {
  return (
    <LayoutGrid breakPoints={{ xs: 12, md: 3 }}>
      <Box marginBottom={2}>
        <Typography variant={'h4'}>{title}</Typography>
      </Box>

      <LayoutGridItem breakPoints={{ xs: 12, md: 9 }}>{children}</LayoutGridItem>
    </LayoutGrid>
  );
};
