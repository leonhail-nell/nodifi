import { SvgIconComponent } from '@mui/icons-material';
import { LoadingButton, LoadingButtonProps } from '@mui/lab';
import {
  Box,
  BoxProps,
  ButtonProps,
  Chip,
  ChipProps,
  IconButton,
  IconButtonProps,
  Stack,
  Tooltip,
  Typography,
  TypographyProps,
} from '@mui/material';
import { ElementType, MouseEvent, ReactElement, ReactNode, isValidElement } from 'react';

export interface PageTitleProps {
  title?: string;
  logo?: Pick<BoxProps<ElementType<HTMLImageElement>>, 'sx' | 'src' | 'alt'>;
  subtitle?: string | ReactNode;
  subtitleProps?: Pick<TypographyProps, 'textTransform'>;
  actions?:
    | ReactElement
    | {
        label: string;
        icon?: SvgIconComponent;
        endIcon?: SvgIconComponent;
        variant?: ButtonProps['variant'];
        onClick?: (e: MouseEvent<HTMLElement>) => void;
        component?: ButtonProps['component'];
        disabled?: ButtonProps['disabled'];
        href?: string;
        download?: string;
        loading?: LoadingButtonProps['loading'];
        tooltip?: string | null;
      }[];
  subaction?: ReactNode;
  iconButton?: {
    icon: SvgIconComponent;
    props?: IconButtonProps;
  };
  statusChip?: {
    label: string;
    props?: ChipProps;
  };
}

export const PageTitle = ({
  title,
  logo,
  subtitle,
  subtitleProps,
  actions,
  subaction,
  iconButton,
  statusChip,
}: PageTitleProps): ReactElement => {
  return (
    <Stack>
      <Stack>
        <Stack
          direction={{
            md: 'row',
            xs: 'column',
          }}
          justifyContent="space-between"
          alignItems="start"
          useFlexGap
        >
          {title && <Typography variant="h2">{title}</Typography>}
          {logo && !title && <Box component={'img'} src={logo.src} alt={logo.alt} sx={logo.sx} maxHeight={'40px'} />}
          {iconButton && (
            <IconButton {...iconButton.props}>
              <iconButton.icon />
            </IconButton>
          )}
          {statusChip && <Chip label={statusChip.label} {...statusChip.props} />}
          {actions && (
            <Stack
              direction={{
                xs: 'column',
                sm: 'row',
              }}
              spacing={1}
              alignItems={{
                xs: 'start',
                sm: 'center',
              }}
              mt={{
                xs: 2,
                md: 0,
              }}
              gap={1}
            >
              {isValidElement(actions) && actions}
              {Array.isArray(actions) &&
                actions.map((action) => (
                  <Tooltip title={action?.tooltip} key={action.label} arrow placement={'bottom'}>
                    <Box>
                      <LoadingButton
                        href={action?.href}
                        disabled={action.disabled}
                        data-testid={`page-${action.label.toLocaleLowerCase()}-button`}
                        component={action?.component ?? 'button'}
                        variant={action?.variant ?? 'contained'}
                        color="primary"
                        download={action?.download}
                        onClick={action.onClick}
                        loading={action?.loading}
                        startIcon={action.icon && <action.icon fontSize="small" />}
                        endIcon={action.endIcon && <action.endIcon fontSize="small" />}
                      >
                        <Typography variant="button">{action.label}</Typography>
                      </LoadingButton>
                    </Box>
                  </Tooltip>
                ))}
            </Stack>
          )}
        </Stack>
      </Stack>

      {!logo && (
        <Stack
          direction={{ xs: 'column', sm: 'row' }}
          justifyContent="space-between"
          alignItems={{ xs: 'left', sm: 'center' }}
          useFlexGap
        >
          <Stack>
            {!!subtitle &&
              (isValidElement(subtitle) ? (
                <Stack>{subtitle}</Stack>
              ) : (
                <Typography
                  mt={{
                    xs: 2,
                    md: 0,
                  }}
                  {...subtitleProps}
                  variant="h3"
                  alignSelf={'start'}
                  sx={{ color: (theme) => theme.palette.text.secondary }}
                >
                  {subtitle}
                </Typography>
              ))}
          </Stack>
          {subaction && (
            <Stack
              mt={{
                xs: 2,
                md: 0,
              }}
              direction="row"
              spacing={1}
              alignItems="center"
              useFlexGap
            >
              {subaction}
            </Stack>
          )}
        </Stack>
      )}
    </Stack>
  );
};
