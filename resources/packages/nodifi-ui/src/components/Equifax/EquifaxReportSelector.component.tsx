import {
  alpha,
  Box,
  Card,
  CardContent,
  CardProps,
  IconButton,
  IconButtonProps,
  Menu,
  MenuItem,
  Stack,
  styled,
  SvgIcon,
  Typography,
} from '@mui/material';
import { GridExpandMoreIcon } from '@mui/x-data-grid';
import { useMemo, useState } from 'react';
import { EquifaxThemeProvider } from '../../themes';
import { IconTile } from '../common/IconTile.component';

interface EquifaxReportSelectorProps {
  title: string;
  description?: string;
  icon?: typeof SvgIcon;
  otherProducts?: App.Equifax.Data.ProductData[];
  onClick?: (product: App.Equifax.Data.ProductData) => void;
}

interface ExpandMoreProps extends IconButtonProps {
  expand: boolean;
}

const ExpandMore = styled((props: ExpandMoreProps) => {
  return <IconButton {...props} />;
})(({ theme }) => ({
  marginLeft: 'auto',
  transition: theme.transitions.create('transform', {
    duration: theme.transitions.duration.shortest,
  }),
  variants: [
    {
      props: ({ expand }) => !expand,
      style: {
        transform: 'rotate(0deg)',
      },
    },
    {
      props: ({ expand }) => !!expand,
      style: {
        transform: 'rotate(180deg)',
      },
    },
  ],
}));

const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  cursor: 'pointer',
  '&:hover': {
    borderColor: theme.palette.primary.main,
    backgroundColor: alpha(theme.palette.primary.main, 0.04),
  },
  '& .MuiCardContent-root': {
    '&:last-child': {
      paddingBottom: '16px',
    },
  },
}));

export const EquifaxReportSelector = ({
  title,
  description,
  icon,
  otherProducts,
  onClick,
}: EquifaxReportSelectorProps) => {
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const [expanded, setExpanded] = useState(false);

  const handleExpandClick = (event: React.MouseEvent<HTMLDivElement>) => {
    setAnchorEl(event.currentTarget);
    setExpanded(!expanded);
  };

  const hasProducts = useMemo(() => (otherProducts?.length ?? 0) > 0, [otherProducts]);

  return (
    <EquifaxThemeProvider>
      <Stack width={'100%'}>
        <StyledCard variant={'outlined'} sx={{ padding: 0 }} onClick={handleExpandClick}>
          <CardContent>
            <Stack
              display={'flex'}
              direction={'row'}
              justifyContent={'space-between'}
              useFlexGap
              spacing={2}
              width={'100%'}
            >
              {icon && <IconTile sx={{ order: 1 }} icon={icon} bgColour={'primary.main'} />}
              <Box
                sx={{ flexGrow: 1, order: 1 }}
                flexDirection={'column'}
                alignSelf={'center'}
                minWidth={0}
                width={'100%'}
              >
                <Typography variant={'h6'} noWrap color={'text.primary'}>
                  {title}
                </Typography>
                <Typography variant={'body1'} noWrap color={'text.primary'}>
                  {description}
                </Typography>
              </Box>
              {hasProducts && (
                <ExpandMore
                  expand={expanded}
                  aria-controls={expanded ? 'groupedMenu' : undefined}
                  aria-haspopup="true"
                  aria-expanded={expanded ? 'true' : undefined}
                  sx={{ order: 2 }}
                >
                  <GridExpandMoreIcon />
                </ExpandMore>
              )}
            </Stack>
          </CardContent>
          {hasProducts && (
            <Menu
              id={'groupedMenu'}
              open={expanded}
              onClose={handleExpandClick}
              anchorEl={anchorEl}
              slotProps={{
                list: {
                  sx: { width: anchorEl && anchorEl.offsetWidth },
                },
              }}
            >
              {otherProducts?.map((product: App.Equifax.Data.ProductData) => (
                <MenuItem
                  key={product.title}
                  onClick={() => onClick?.(product)}
                  sx={{
                    justifyContent: 'stretch',
                    paddingInline: 2,
                  }}
                >
                  {product.title}
                </MenuItem>
              ))}
            </Menu>
          )}
        </StyledCard>
      </Stack>
    </EquifaxThemeProvider>
  );
};
