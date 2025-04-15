import { List, ListItem, ListItemProps, ListProps } from '@mui/material';

export const UnorderedListItem = ({ children, ...rest }: ListItemProps) => (
  <ListItem disablePadding sx={{ display: 'list-item', paddingX: 1 }} {...rest}>
    {children}
  </ListItem>
);

export const UnorderedList = ({ children, ...rest }: ListProps) => (
  <List
    sx={{
      listStyleType: 'disc',
      listStylePosition: 'inside',
    }}
    disablePadding
    {...rest}
  >
    {children}
  </List>
);
