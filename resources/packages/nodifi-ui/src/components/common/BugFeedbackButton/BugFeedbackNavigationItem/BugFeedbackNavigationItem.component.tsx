import { NavigationItemProps } from '@/components';
import { ListItem, ListItemButton, ListItemIcon, ListItemText, Typography, styled } from '@mui/material';

export const FeedbackListItem = styled(ListItem)(({ theme }) => ({
  backgroundColor: theme.palette.info.main,
  color: theme.palette.common.white,
  borderRadius: theme.spacing(1),
  paddingTop: 0,
  paddingBottom: 0,
  paddingLeft: 0,
  paddingRight: 0,
  overflow: 'hidden',
  marginBottom: theme.spacing(1),
  '> .MuiListItemButton-root': {
    '&:hover': {
      backgroundColor: theme.palette.info.dark,
      color: theme.palette.common.white,
      '> .MuiListItemIcon-root': {
        color: theme.palette.common.white,
      },
    },
    '> .MuiListItemIcon-root': {
      color: theme.palette.common.white,
    },
  },
}));

export const BugFeedbackNavigationItem = ({ title, onClick, icon }: NavigationItemProps) => {
  const Icon = icon;

  return (
    <FeedbackListItem>
      <ListItemButton onClick={onClick}>
        {Icon && (
          <ListItemIcon sx={{ justifyContent: 'flex-start', minWidth: 'inherit', marginRight: 0.75 }}>
            <Icon />
          </ListItemIcon>
        )}

        <ListItemText>
          <Typography variant={'body2'}>{title}</Typography>
        </ListItemText>
      </ListItemButton>
    </FeedbackListItem>
  );
};
