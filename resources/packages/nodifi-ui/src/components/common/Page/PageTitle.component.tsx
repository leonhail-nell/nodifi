import ViewSidebarOutlined from '@mui/icons-material/ViewSidebarOutlined';
import { Button, Stack, StackProps, SvgIcon, Typography, useMediaQuery, useTheme } from '@mui/material';
import { isValidElement, ReactElement, ReactNode, useMemo } from 'react';
import { useRouteHandle } from '../../../hooks';
import { useLayoutProvider } from '../../../providers';
import { PageVariants } from '../../../types';
import { PageTitleMeta } from './PageTitleMeta.component';
import { PageWrapper } from './PageWrapper.component';

export interface PageTitleProps extends StackProps {
  title?: string;
  description?: string;
  subtitle?: string | ReactNode;
  variant?: PageVariants;
  control?: () => void;
  icon?: typeof SvgIcon;
  startAdornment?: string | ReactNode;
  endAdornment?: string | ReactNode;
}

export const PageTitle = ({
  title,
  description,
  subtitle,
  variant = 'standard',
  icon,
  startAdornment,
  endAdornment,
  ...rest
}: PageTitleProps): ReactElement => {
  const { showApplicationBar } = useRouteHandle();
  const {
    applicationBarControl: { isApplicationBarOpen, handleOpenApplicationBar },
  } = useLayoutProvider();

  const Icon = icon;

  const theme = useTheme();
  const isLargeOrSmaller = useMediaQuery((theme) => theme.breakpoints.down('lg'));

  const titleFontSize = useMemo(() => (variant !== 'compact' ? 'h2' : 'h5'), [variant]);
  const subtitleFontSize = useMemo(() => (variant !== 'compact' ? 'h3' : 'h6'), [variant]);

  return (
    <>
      <PageTitleMeta>
        <title>{title}</title>
        {description && <meta name="description" content={description} />}
        <meta name="apple-mobile-web-app-capable" content="yes" />
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
        {theme?.palette.sidebar.main && <meta name="theme-color" content={theme.palette.sidebar.main} />}
      </PageTitleMeta>

      <PageWrapper variant={variant} {...rest}>
        {startAdornment && isValidElement(startAdornment) && (
          <Stack sx={{ width: '100%', marginBottom: 2 }}>{startAdornment}</Stack>
        )}

        {Icon && (
          <Stack sx={{ marginRight: 2 }}>
            <Icon fontSize={'large'} color={'primary'} />
          </Stack>
        )}

        {(title || subtitle) && (
          <Stack flexGrow={1}>
            {title && <Typography variant={titleFontSize}>{title}</Typography>}
            {subtitle && isValidElement(subtitle) && (
              <Typography variant={subtitleFontSize} color={'text.secondary'} sx={{ lineHeight: 1 }}>
                {subtitle}
              </Typography>
            )}
          </Stack>
        )}

        {endAdornment && isValidElement(endAdornment) && <Stack>{endAdornment}</Stack>}

        {showApplicationBar && isLargeOrSmaller && variant !== 'flexible' && (
          <Button
            variant="contained"
            sx={(theme) => ({
              width: 34,
              height: 34,
              backgroundColor: theme.palette.primary.lighter,
              color: theme.palette.primary.main,
              boxShadow: 'none',
              minWidth: 0,
              borderRadius: 0.8,
              marginLeft: {
                xs: 0,
                sm: 1,
              },
              marginTop: {
                xs: 1,
                sm: 'auto',
              },
              marginBottom: 'auto',
            })}
            onClick={() => handleOpenApplicationBar(!isApplicationBarOpen)}
          >
            <ViewSidebarOutlined />
          </Button>
        )}
      </PageWrapper>
    </>
  );
};
