import CheckOutlined from '@mui/icons-material/CheckOutlined';
import { Box, Stack, Typography } from '@mui/material';
import Tab, { TabOwnProps } from '@mui/material/Tab';

export interface DocumentCollectionRequestsTabsProps extends TabOwnProps {
  label: string;
  isHeading?: boolean;
  isChecked?: boolean;
}

export const DocumentCollectionRequestsTabs = ({
  label,
  isHeading = false,
  isChecked = false,
  ...rest
}: DocumentCollectionRequestsTabsProps) => {
  return isHeading ? (
    <Tab
      sx={{ textTransform: 'none', p: 0, alignItems: 'start', pointerEvents: 'none' }}
      label={<Typography variant="body2">{label}</Typography>}
    />
  ) : (
    <Tab
      {...rest}
      sx={{ textTransform: 'none', p: 0, alignItems: 'start' }}
      label={
        <Stack direction={'row'} spacing={1}>
          <Box width={21}>{isChecked && <CheckOutlined />}</Box>
          <Typography color="inherit" noWrap textOverflow={'ellipsis'} textAlign={'left'} width={170}>
            {label}
          </Typography>
        </Stack>
      }
    />
  );
};
