import Download from '@mui/icons-material/Download';
import HideImageOutlined from '@mui/icons-material/HideImageOutlined';
import Undo from '@mui/icons-material/Undo';
import { Box, Button, Stack, SxProps, Theme } from '@mui/material';
import { t } from '@nodifi/i18n';
import { useCallback } from 'react';
import { Control, Controller, FieldPath, useFormState } from 'react-hook-form';
import { GroupSettingsThemeSchemaType } from '../../schemas';
import { StyledCard } from '../Cards/StyledCard.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { FileInputField } from '../Forms/FileInputField/FileInputField.component';

type LogoUploadFieldProps = {
  name: Extract<
    FieldPath<GroupSettingsThemeSchemaType>,
    'darkLogo' | 'lightLogo' | 'appIcon' | 'introducerPortalHeroImage'
  >;
  fieldId: string;
  label: string;
  onClearLogo: () => void;
  onRevertLogo: () => void;
  control: Control<GroupSettingsThemeSchemaType>;
  showClearImageButton?: boolean;
  previewUrl?: string;
  currentFile: File | null;
  previewCardSx?: SxProps<Theme>;
  previewImageSx?: SxProps<Theme>;
  helpText?: string;
};

export const LogoUploadField = ({
  name,
  fieldId,
  label,
  control,
  onClearLogo,
  onRevertLogo,
  showClearImageButton,
  previewUrl,
  currentFile,
  previewCardSx,
  previewImageSx,
  helpText = t('logoUpload.helpText', { ns: 'fields', fileTypes: 'JPG, PNG', fileSize: '512KB' }),
}: LogoUploadFieldProps) => {
  const { errors } = useFormState({ control });

  const defaultPreviewCardSx: SxProps<Theme> = { height: '150px' };
  const defaultPreviewImageSx: SxProps<Theme> = { maxHeight: '80px', maxWidth: '200px' };

  const handleDownloadImage = useCallback(async () => {
    if (currentFile) {
      const link = document.createElement('a');

      link.href = URL.createObjectURL(currentFile);
      link.download = currentFile.name || 'logo';
      document.body.appendChild(link);
      link.click();

      document.body.removeChild(link);
      return;
    }

    if (previewUrl) {
      const response = await fetch(previewUrl);
      const blobImage = await response.blob();
      const href = URL.createObjectURL(blobImage);
      const link = document.createElement('a');

      link.href = href;
      link.download = previewUrl.split('/').pop() || 'logo';
      document.body.appendChild(link);
      link.click();

      document.body.removeChild(link);
      window.URL.revokeObjectURL(href);
      return;
    }
  }, [currentFile, previewUrl]);

  return (
    <Stack spacing={2} flexGrow={1}>
      <FieldWrapper
        fieldId={fieldId}
        label={label}
        error={!!errors[name]}
        errorMessage={errors[name]?.message}
        renderField={(error, id) => (
          <Controller
            name={name}
            control={control}
            render={({ field }) => (
              <FileInputField
                id={id}
                acceptedTypes={['image/jpeg', 'image/jpg', 'image/png']}
                placeholder={'Select File'}
                error={error}
                {...field}
              />
            )}
          />
        )}
        helpText={helpText}
      />

      <StyledCard sx={{ ...defaultPreviewCardSx, ...previewCardSx }}>
        <Stack alignItems={'center'} justifyContent={'center'} height={'100%'}>
          {previewUrl && (
            <Box component={'img'} src={previewUrl} sx={{ ...defaultPreviewImageSx, ...previewImageSx }} />
          )}
        </Stack>
      </StyledCard>

      <Stack direction={'row'} spacing={1}>
        {showClearImageButton && (
          <Button onClick={onClearLogo} startIcon={<HideImageOutlined />}>
            Clear Image
          </Button>
        )}

        {currentFile && (
          <Button onClick={onRevertLogo} startIcon={<Undo />}>
            Revert Image
          </Button>
        )}

        {(previewUrl || currentFile) && (
          <Button onClick={handleDownloadImage} startIcon={<Download />}>
            Download
          </Button>
        )}
      </Stack>
    </Stack>
  );
};
