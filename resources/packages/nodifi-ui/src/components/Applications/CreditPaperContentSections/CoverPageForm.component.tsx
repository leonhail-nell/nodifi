import RestoreOutlined from '@mui/icons-material/RestoreOutlined';
import { IconButton, InputAdornment, OutlinedInput, Tooltip } from '@mui/material';
import { Fragment, useMemo } from 'react';
import { Controller, useFormContext, useWatch } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { ColorInputField } from '../../Forms/ColorInputField/ColorInputField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ContentSection } from '../ContentSection.component';

export const CoverPageForm = ({
  defaults,
}: {
  defaults: { title: string; subtitle: string; documentColour: string };
}) => {
  const {
    control,
    register,
    setValue,
    resetField,
    formState: { errors },
  } = useFormContext<CreditPaperContentSchemaType>();
  const coverPage = useWatch({ control, name: 'coverPage' });

  const coverPageSubHeading = useMemo(() => {
    return [coverPage.title, coverPage.subtitle].join(coverPage.title && coverPage.subtitle ? ' • ' : '');
  }, [coverPage.title, coverPage.subtitle]);

  return (
    <ContentSection
      heading={'Cover Page'}
      subHeading={coverPageSubHeading}
      enabled={coverPage.enabled}
      expanded={coverPage.expanded}
      onEnabled={(enabled) => setValue('coverPage.enabled', enabled)}
      onExpanded={(expanded) => setValue('coverPage.expanded', expanded)}
      data-testid={'credit-paper-content-section-cover-page'}
    >
      <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} container spacing={3}>
        <FieldWrapper
          label={'Title'}
          fieldId={'coverPage.title'}
          renderField={() => (
            <OutlinedInput
              id={'coverPage.title'}
              {...register('coverPage.title')}
              endAdornment={
                <Fragment>
                  {coverPage.title !== defaults.title && (
                    <Tooltip title={'Reset'} placement={'top'}>
                      <InputAdornment position={'end'}>
                        <IconButton onClick={() => resetField('coverPage.title', { defaultValue: defaults.title })}>
                          <RestoreOutlined />
                        </IconButton>
                      </InputAdornment>
                    </Tooltip>
                  )}
                </Fragment>
              }
            />
          )}
        />

        <FieldWrapper
          label={'Subtitle'}
          fieldId={'coverPage.subtitle'}
          renderField={() => (
            <OutlinedInput
              id={'coverPage.subtitle'}
              {...register('coverPage.subtitle')}
              endAdornment={
                <Fragment>
                  {coverPage.subtitle !== defaults.subtitle && (
                    <Tooltip title={'Reset'} placement={'top'}>
                      <InputAdornment position={'end'}>
                        <IconButton
                          onClick={() => resetField('coverPage.subtitle', { defaultValue: defaults.subtitle })}
                        >
                          <RestoreOutlined />
                        </IconButton>
                      </InputAdornment>
                    </Tooltip>
                  )}
                </Fragment>
              }
            />
          )}
        />

        <FieldWrapper
          label={'Document Colour'}
          fieldId={'coverPage.documentColour'}
          error={!!errors.coverPage?.documentColour}
          errorMessage={errors.coverPage?.documentColour?.message}
          renderField={() => (
            <Controller
              name={'coverPage.documentColour'}
              control={control}
              render={({ field }) => (
                <ColorInputField
                  {...field}
                  error={!!errors.coverPage?.documentColour}
                  endAdornment={
                    coverPage.documentColour !== defaults.documentColour && (
                      <Tooltip title={'Reset'} placement={'top'}>
                        <InputAdornment position={'end'}>
                          <IconButton
                            onClick={() =>
                              resetField('coverPage.documentColour', { defaultValue: defaults.documentColour })
                            }
                          >
                            <RestoreOutlined />
                          </IconButton>
                        </InputAdornment>
                      </Tooltip>
                    )
                  }
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </ContentSection>
  );
};
