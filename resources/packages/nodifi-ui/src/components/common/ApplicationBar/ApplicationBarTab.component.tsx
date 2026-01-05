import { Box, SvgIcon, Typography } from '@mui/material';

interface ApplicationBarTabProps {
  id: string;
  name: string;
  icon: typeof SvgIcon;
  currentTab: string;
  onClick: () => void;
}

export const ApplicationBarTab = ({ id, name, icon, currentTab, onClick }: ApplicationBarTabProps) => {
  const Icon = icon;

  return (
    <Box
      component={'a'}
      display={'flex'}
      flexDirection={'column'}
      alignItems={'center'}
      width={'100%'}
      mb={1.5}
      sx={{ cursor: 'pointer', textDecoration: 'none' }}
      onClick={onClick}
    >
      <Box
        sx={(theme) => ({
          width: '100%',
          textAlign: 'center',
          color: currentTab === id ? theme.palette.primary.main : theme.palette.text.primary,
          backgroundColor: currentTab === id ? theme.palette.primary.lighter : 'transparent',
          borderRadius: '4px',
          p: 0.5,
          lineHeight: 1,
          '&:hover': {
            backgroundColor: theme.palette.primary.lighter,
          },
        })}
      >
        <Icon />
      </Box>
      <Typography variant="small">{name}</Typography>
    </Box>
  );
};
