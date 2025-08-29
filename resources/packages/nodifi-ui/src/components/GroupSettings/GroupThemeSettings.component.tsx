import { zodResolver } from '@hookform/resolvers/zod';
import Replay from '@mui/icons-material/Replay';
import { Box, Button, MenuItem, Select, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  AccountSettingsGroupEnumBrandImageType,
  EnumsBrandLogoPreference,
  TypeOfAccountSettingsGroupEnumBrandImageType,
} from '@nodifi/types';
import { groupSettingsThemeSchema, GroupSettingsThemeSchemaType } from '@nodifi/ui/src/schemas';
import { useCallback, useMemo } from 'react';
import { Controller, FieldPath, useForm, useFormState, useWatch } from 'react-hook-form';
import { useDeleteGroupLogo, useGroupTheme, useUpdateGroupTheme } from '../../hooks';
import { useNotifications } from '../../providers';
import { StyledCard } from '../Cards/StyledCard.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { ColorInputField } from '../Forms/ColorInputField/ColorInputField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { LogoUploadField } from './LogoUploadField.component';
import { SidebarPreview } from './SidebarPreview.component';

type GroupThemeSettingsProps = {
  hideLoginHeroImage?: boolean;
};

export const GroupThemeSettings = ({ hideLoginHeroImage }: GroupThemeSettingsProps) => {
  const { data: theme } = useGroupTheme();
  const { addNotification } = useNotifications();
  const { mutate: deleteGroupLogo } = useDeleteGroupLogo();
  const { mutate: updateGroupTheme, isPending } = useUpdateGroupTheme();
  const methods = useForm<GroupSettingsThemeSchemaType>({
    defaultValues: {
      lightLogo: null,
      darkLogo: null,
      appIcon: null,
      introducerPortalHeroImage: null,
      primaryColour: '',
      secondaryColour: '',
      tertiaryColour: '',
      sidebar: {
        main: '',
        contrast: '',
        contrastText: '',
        logoPreference: EnumsBrandLogoPreference.Light,
      },
    },
    resolver: zodResolver(groupSettingsThemeSchema),
    mode: 'onBlur',
    ...(theme && {
      values: {
        lightLogo: null,
        darkLogo: null,
        appIcon: null,
        introducerPortalHeroImage: null,
        primaryColour: theme.primary,
        secondaryColour: theme.secondary,
        tertiaryColour: theme.tertiary,
        sidebar: {
          main: theme.sidebar.main,
          contrast: theme.sidebar.contrast,
          contrastText: theme.sidebar.contrastText,
          logoPreference: theme.sidebar.logoPreference,
        },
      },
    }),
  });
  const { control, setValue, handleSubmit, clearErrors, getValues } = methods;

  const { errors } = useFormState({
    control,
  });

  const [
    lightLogo,
    darkLogo,
    appIcon,
    introducerPortalHeroImage,
    tertiaryColour,
    sidebarMain,
    sidebarContrast,
    sidebarContrastText,
    logoPreference,
  ] = useWatch({
    control,
    name: [
      'lightLogo',
      'darkLogo',
      'appIcon',
      'introducerPortalHeroImage',
      'tertiaryColour',
      'sidebar.main',
      'sidebar.contrast',
      'sidebar.contrastText',
      'sidebar.logoPreference',
    ],
  });

  const logoPreviewUrl = useCallback((file?: File) => {
    if (file && file instanceof File && file.type.startsWith('image/')) {
      return URL.createObjectURL(file);
    }
    return undefined;
  }, []);

  const handleRevertLogo = useCallback(
    (name: FieldPath<GroupSettingsThemeSchemaType>) => {
      setValue(name, '');
      clearErrors(name);
    },
    [clearErrors, setValue]
  );

  const handleClearLogo = useCallback(
    (type: TypeOfAccountSettingsGroupEnumBrandImageType) => {
      deleteGroupLogo(type);
    },
    [deleteGroupLogo]
  );

  const handleResetColours = useCallback(() => {
    updateGroupTheme(
      {
        ...getValues(),
        primaryColour: '',
        secondaryColour: '',
        tertiaryColour: '',
      },
      {
        onSuccess: () => {
          addNotification({
            title: 'Colours reset successfully.',
            severity: 'success',
          });
        },
        onError: () => {
          addNotification({
            title: 'Error resetting colours.',
            severity: 'error',
          });
        },
      }
    );
  }, [addNotification, getValues, updateGroupTheme]);

  const handleResetSidebarColours = useCallback(() => {
    updateGroupTheme(
      {
        ...getValues(),
        sidebar: {
          main: '',
          contrast: '',
          contrastText: '',
          logoPreference: EnumsBrandLogoPreference.Light,
        },
      },
      {
        onSuccess: () => {
          addNotification({
            title: 'Sidebar colours reset successfully.',
            severity: 'success',
          });
        },
        onError: () => {
          addNotification({
            title: 'Error resetting sidebar colours.',
            severity: 'error',
          });
        },
      }
    );
  }, [addNotification, getValues, updateGroupTheme]);

  const handleSubmitForm = useCallback(() => {
    handleSubmit(
      (data) => {
        updateGroupTheme(data, {
          onSuccess: () => {
            addNotification({
              title: 'Theme updated successfully.',
              severity: 'success',
            });

            setValue('lightLogo', null);
            setValue('darkLogo', null);
            setValue('appIcon', null);
          },
          onError: () => {
            addNotification({
              title: 'Error updating theme.',
              severity: 'error',
            });
          },
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, updateGroupTheme, setValue, addNotification]);

  const darkLogoUrl = useMemo(() => {
    return (darkLogo && logoPreviewUrl(darkLogo)) || (theme && theme?.branding.logos.large.dark) || undefined;
  }, [logoPreviewUrl, darkLogo, theme]);

  const lightLogoUrl = useMemo(() => {
    return (lightLogo && logoPreviewUrl(lightLogo)) || (theme && theme?.branding.logos.large.light) || undefined;
  }, [logoPreviewUrl, lightLogo, theme]);

  const appIconUrl = useMemo(() => {
    return (appIcon && logoPreviewUrl(appIcon)) || (theme && theme?.branding.logos.small.light) || undefined;
  }, [logoPreviewUrl, appIcon, theme]);

  const crmLogoUrl = useMemo(() => {
    return (theme && theme?.branding.logos.crmLogo) || undefined;
  }, [theme]);

  const introducerPortalHeroImageUrl = useMemo(() => {
    return (
      (introducerPortalHeroImage && logoPreviewUrl(introducerPortalHeroImage)) ||
      (theme && theme?.branding.introducerPortalHeroImage) ||
      undefined
    );
  }, [introducerPortalHeroImage, logoPreviewUrl, theme]);

  const previewLogo = useMemo(() => {
    return (logoPreference === EnumsBrandLogoPreference.Dark ? darkLogoUrl : lightLogoUrl) || crmLogoUrl;
  }, [crmLogoUrl, darkLogoUrl, lightLogoUrl, logoPreference]);

  return (
    <LayoutGrid breakPoints={{ xs: 12, md: 4 }} columnSpacing={2} marginBottom={10}>
      <Box marginBottom={2}>
        <Typography variant={'h4'}>Branding</Typography>
        <Typography color={'text.secondary'}>
          Configure the settings for your branded portal and communication.
        </Typography>
      </Box>

      <LayoutGridItem breakPoints={{ xs: 12, md: 8 }}>
        <Stack spacing={3}>
          <Stack spacing={2}>
            <Typography variant={'h5'}>Logo</Typography>

            <LayoutGrid breakPoints={{ xs: 12, md: 6 }} spacing={3}>
              <LogoUploadField
                name={'darkLogo'}
                fieldId={'darkLogo'}
                label={'Dark'}
                control={control}
                currentFile={darkLogo}
                previewUrl={darkLogoUrl}
                showClearImageButton={!!theme?.branding.logos.large.dark}
                onClearLogo={() => handleClearLogo(AccountSettingsGroupEnumBrandImageType.LargeDark)}
                onRevertLogo={() => handleRevertLogo('darkLogo')}
              />

              <LogoUploadField
                name={'lightLogo'}
                fieldId={'lightLogo'}
                label={'Light'}
                control={control}
                currentFile={lightLogo}
                previewUrl={lightLogoUrl}
                showClearImageButton={!!theme?.branding.logos.large.light}
                onClearLogo={() => handleClearLogo(AccountSettingsGroupEnumBrandImageType.LargeLight)}
                onRevertLogo={() => handleRevertLogo('lightLogo')}
                previewCardSx={{ backgroundColor: '#000000' }}
              />

              <LogoUploadField
                name={'appIcon'}
                fieldId={'appIcon'}
                label={'App Icon'}
                control={control}
                currentFile={appIcon}
                previewUrl={appIconUrl}
                showClearImageButton={!!theme?.branding.logos.small.light}
                onClearLogo={() => handleClearLogo(AccountSettingsGroupEnumBrandImageType.SmallLight)}
                onRevertLogo={() => handleRevertLogo('appIcon')}
                previewCardSx={{ backgroundColor: '#FFFFFF' }}
                previewImageSx={{ height: '80px', width: '80px', borderRadius: '8px' }}
              />

              <Stack spacing={2} flexGrow={1}>
                <FieldWrapper
                  fieldId={'crmLogo'}
                  label={'Default Logo'}
                  disableHelperText
                  renderField={() => (
                    <Stack spacing={3}>
                      <Typography variant={'small'} color={'text.secondary'} mt={1.5}>
                        The default logo will be used when a light or dark version has not been uploaded.
                      </Typography>

                      <StyledCard sx={{ height: '150px' }}>
                        <Stack alignItems={'center'} justifyContent={'center'} height={'100%'}>
                          {crmLogoUrl && (
                            <Box component={'img'} src={crmLogoUrl} sx={{ maxHeight: '80px', maxWidth: '200px' }} />
                          )}
                        </Stack>
                      </StyledCard>
                    </Stack>
                  )}
                />
              </Stack>
            </LayoutGrid>
          </Stack>

          <Stack spacing={2}>
            <Typography variant={'h5'}>Colours</Typography>

            <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 3 }} columnSpacing={3}>
              <FieldWrapper
                fieldId={'primaryColour'}
                label={'Primary'}
                error={!!errors.primaryColour}
                errorMessage={errors.primaryColour?.message}
                disableHelperText
                renderField={(error) => (
                  <Controller
                    name="primaryColour"
                    control={control}
                    render={({ field }) => <ColorInputField error={error} {...field} />}
                  />
                )}
              />

              <FieldWrapper
                fieldId={'secondaryColour'}
                label={'Secondary'}
                error={!!errors.secondaryColour}
                errorMessage={errors.secondaryColour?.message}
                disableHelperText
                renderField={(error) => (
                  <Controller
                    name="secondaryColour"
                    control={control}
                    render={({ field }) => <ColorInputField error={error} {...field} />}
                  />
                )}
              />

              <FieldWrapper
                fieldId={'tertiaryColour'}
                label={'Accent'}
                error={!!errors.tertiaryColour}
                errorMessage={errors.tertiaryColour?.message}
                disableHelperText
                renderField={(error) => (
                  <Controller
                    name="tertiaryColour"
                    control={control}
                    render={({ field }) => <ColorInputField error={error} {...field} />}
                  />
                )}
              />
            </LayoutGrid>

            <Box>
              <Button startIcon={<Replay />} onClick={handleResetColours}>
                Reset Colours
              </Button>
            </Box>

            <Typography variant={'h6'}>Sidebar</Typography>

            <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 3 }} columnSpacing={3}>
              <FieldWrapper
                fieldId={'main'}
                label={'Background'}
                error={!!errors.sidebar?.main}
                errorMessage={errors.sidebar?.main?.message}
                disableHelperText
                renderField={(error) => (
                  <Controller
                    name="sidebar.main"
                    control={control}
                    render={({ field }) => <ColorInputField error={error} {...field} />}
                  />
                )}
              />

              <FieldWrapper
                fieldId={'sidebarContrast'}
                label={'Contrast'}
                error={!!errors.sidebar?.contrast}
                errorMessage={errors.sidebar?.contrast?.message}
                disableHelperText
                renderField={(error) => (
                  <Controller
                    name="sidebar.contrast"
                    control={control}
                    render={({ field }) => <ColorInputField error={error} {...field} />}
                  />
                )}
              />

              <FieldWrapper
                fieldId={'sidebarContrastText'}
                label={'Contrast Text'}
                error={!!errors.sidebar?.contrastText}
                errorMessage={errors.sidebar?.contrastText?.message}
                disableHelperText
                renderField={(error) => (
                  <Controller
                    name="sidebar.contrastText"
                    control={control}
                    render={({ field }) => <ColorInputField error={error} {...field} />}
                  />
                )}
              />

              <FieldWrapper
                fieldId="logoPreference"
                label={'Logo'}
                error={!!errors.sidebar?.logoPreference}
                errorMessage={errors.sidebar?.logoPreference?.message}
                disableHelperText
                renderField={(_, id) => (
                  <Controller
                    control={control}
                    name={'sidebar.logoPreference'}
                    render={({ field: { ref, value, ...field } }) => (
                      <Select id={id} inputRef={ref} value={value || ''} {...field} fullWidth>
                        <MenuItem value={'dark'}>Dark</MenuItem>
                        <MenuItem value={'light'}>Light</MenuItem>
                      </Select>
                    )}
                  />
                )}
              />
            </LayoutGrid>

            <Box>
              <Button startIcon={<Replay />} onClick={handleResetSidebarColours}>
                Reset Colours
              </Button>
            </Box>

            <SidebarPreview
              logos={{
                small: appIconUrl,
                large: previewLogo,
              }}
              accentColour={tertiaryColour}
              sidebarMainColour={sidebarMain}
              sidebarContrastColour={sidebarContrast}
              sidebarContrastTextColour={sidebarContrastText}
            />
          </Stack>

          {hideLoginHeroImage && (
            <Stack spacing={2}>
              <Stack>
                <Typography variant={'h6'}>Login Hero Image</Typography>

                <Typography sx={(theme) => ({ color: theme.palette.text.secondary })}>
                  The hero image is shown on the left hand side of the login form. Please note; if you image contains
                  text we can not guarantee it will all be shown as the space for this image will change based on the
                  browser window size.
                </Typography>
              </Stack>

              <LayoutGrid breakPoints={{ xs: 12, md: 6 }} spacing={3}>
                <LogoUploadField
                  name={'introducerPortalHeroImage'}
                  fieldId={'introducerPortalHeroImage'}
                  label={'Introducer Portal'}
                  control={control}
                  currentFile={introducerPortalHeroImage}
                  previewUrl={introducerPortalHeroImageUrl}
                  showClearImageButton={!!theme?.branding.introducerPortalHeroImage}
                  onClearLogo={() => handleClearLogo(AccountSettingsGroupEnumBrandImageType.IntroducerPortalHero)}
                  onRevertLogo={() => handleRevertLogo('introducerPortalHeroImage')}
                  previewImageSx={{ maxHeight: '100%', maxWidth: '100%' }}
                  helpText={t('logoUpload.helpText', { ns: 'fields', fileTypes: 'JPG, PNG', fileSize: '2MB' })}
                />
              </LayoutGrid>
            </Stack>
          )}

          <Stack direction={'row-reverse'}>
            <Button onClick={handleSubmitForm} variant={'contained'} loading={isPending}>
              Save Branding
            </Button>
          </Stack>
        </Stack>
      </LayoutGridItem>
    </LayoutGrid>
  );
};
