import Edit from '@mui/icons-material/Edit';
import { IconButton, ListItem, ListItemProps, ListItemText, Stack, Typography, TypographyProps } from '@mui/material';
import { ReactElement } from 'react';

interface StyledListItemProps extends ListItemProps {
  title: string;
  titleVariant?: TypographyProps['variant'];
  subtitle?: string;
  secondaryTitle?: string;
  icon?: ReactElement;
  onClick?: () => void;
  isLastRow: boolean;
}

export const StyledListItem = ({
  title,
  subtitle,
  secondaryTitle,
  onClick,
  titleVariant = 'body2',
  icon = <Edit fontSize={'small'} />,
  isLastRow = false,
  ...rest
}: StyledListItemProps): ReactElement => {
  return (
    <ListItem divider={!isLastRow} disablePadding sx={{ gap: 2 }} {...rest}>
      <ListItemText>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} spacing={1}>
          <Typography variant={titleVariant}>{title}</Typography>
          {secondaryTitle && <Typography variant={'small'}>{secondaryTitle}</Typography>}
        </Stack>
        {subtitle && (
          <Typography variant={'small'} color={'textSecondary'}>
            {subtitle}
          </Typography>
        )}
      </ListItemText>
      {icon && onClick && (
        <IconButton size={'small'} onClick={onClick}>
          {icon}
        </IconButton>
      )}
    </ListItem>
  );
};
