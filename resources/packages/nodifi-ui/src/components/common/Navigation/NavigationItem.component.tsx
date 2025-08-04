import Check from '@mui/icons-material/Check';
import {
  ListItem,
  ListItemButton,
  ListItemButtonProps,
  ListItemIcon,
  ListItemProps,
  ListItemText,
  Typography,
  styled,
} from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';

export interface NavigationItemProps extends Omit<ListItemProps, 'onClick'> {
  title: string;
  onClick?: ListItemButtonProps['onClick'];
  icon?: typeof SvgIcon;
  isActive?: boolean;
  isComplete?: boolean;
}

export const NavigationListItem = styled(ListItem, {
  shouldForwardProp: (prop) => prop !== 'isActive',
})<{ isActive?: boolean }>(({ theme, isActive }) => ({
  backgroundColor: isActive ? theme.palette.primary.lighter : theme.palette.grey[200],
  color: isActive ? theme.palette.primary.main : theme.palette.text.primary,
  borderRadius: theme.spacing(1),
  paddingTop: 0,
  paddingBottom: 0,
  paddingLeft: 0,
  paddingRight: 0,
  overflow: 'hidden',
  marginBottom: theme.spacing(1),
  '> .MuiListItemButton-root': {
    '&:hover': {
      backgroundColor: theme.palette.primary.lighter,
      color: theme.palette.primary.main,
      '> .MuiListItemIcon-root': {
        color: theme.palette.primary.main,
      },
    },
    '> .MuiListItemIcon-root': {
      color: isActive ? theme.palette.primary.main : theme.palette.text.primary,
    },
  },
}));

export const NavigationItem = ({ title, onClick, icon, isActive, isComplete, ...rest }: NavigationItemProps) => {
  const Icon = icon;

  return (
    <NavigationListItem isActive={isActive} {...rest}>
      <ListItemButton onClick={onClick}>
        {Icon && (
          <ListItemIcon sx={{ justifyContent: 'flex-start', minWidth: 'inherit', marginRight: 0.75 }}>
            <Icon />
          </ListItemIcon>
        )}

        <ListItemText>
          <Typography variant="body2">{title}</Typography>
        </ListItemText>

        {isComplete && (
          <ListItemIcon sx={{ justifyContent: 'flex-end' }}>
            <Check />
          </ListItemIcon>
        )}
      </ListItemButton>
    </NavigationListItem>
  );
};
