import SearchOutlined from '@mui/icons-material/SearchOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { Alert, AlertTitle, Autocomplete, Button, Stack, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { EnumsTrustType, NodifiEnumKindsBusiness } from '@nodifi/types';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat, entityTypeOptions, industryOptions, Modal, trustEntityTypeOptions } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { CommercialEntitySchemaType } from '../../../../schemas';
import { AbnLookupDrawer, AbnLookupDrawerProps } from '../../../AbnLookup/AbnLookupDrawer.component';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../../common/LayoutGrid/LayoutGridItem';
import { AddressField } from '../../../Forms/AddressField/AddressField.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedField } from '../../../Forms/MaskedField.component';
import { TextEditorField } from '../../../Forms/TextEditorField/TextEditorField.component';

type CommercialEntityForm = {
  enableSearch?: boolean;
  isTrust?: boolean;
};

export const CommercialEntityForm = ({ isTrust, enableSearch = false }: CommercialEntityForm) => {
  const [open, close] = useModal(Modal.SearchAbnDrawer);

  const {
    formState: { errors, dirtyFields },
    control,
    watch,
    register,
    setValue,
  } = useFormContext<CommercialEntitySchemaType>();

  const entityType = watch('entityType');
  const id = watch('id');
  const abn = watch('abn');

  const typeOptions = isTrust ? trustEntityTypeOptions : entityTypeOptions;

  const handleSelectAbn: AbnLookupDrawerProps['onSelected'] = useCallback(
    (selected) => {
      setValue('abn', selected.abn ?? '');
      setValue('abnRegistrationDate', selected.abnRegistered ? new Date(selected.abnRegistered) : null);
      setValue('gstRegistrationDate', selected.gstRegistered ? new Date(selected.gstRegistered) : null);
      setValue('legalEntityName', selected.legalEntityName ?? '');
      setValue('acn', selected?.acn ?? '');
      close();
    },
    [close, setValue]
  );

  return (
    <>
      <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12 }}>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'entityType'}
            label={'Entity Type'}
            error={!!errors.entityType}
            errorMessage={errors.entityType?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'entityType'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'entityType'}
                    onChange={(_, data) => {
                      onChange(data?.value);
                    }}
                    value={typeOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.label === value.label}
                    options={typeOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        {entityType === NodifiEnumKindsBusiness.Trust ? (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'trustType'}
              label={'Trust Type'}
              error={!!errors.trustType}
              errorMessage={errors.trustType?.message}
              renderField={(error, id) => (
                <Controller
                  control={control}
                  name={'trustType'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={id}
                      onChange={(_, data) => onChange(data)}
                      value={value ?? null}
                      isOptionEqualToValue={(option, value) => option === value}
                      options={Object.values(EnumsTrustType)}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </LayoutGridItem>
        ) : (
          <LayoutGridItem breakPoints={{ xs: 0, sm: 6 }} />
        )}

        {dirtyFields.entityType && id && (
          <LayoutGridItem breakPoints={{ xs: 12 }} marginBottom={1}>
            <Alert severity={'warning'} icon={<WarningAmber fontSize={'small'} />}>
              <AlertTitle sx={{ fontSize: 14 }} color={'inherit'}>
                Changing the entity type will remove all direct relationships from this entity. These relationships can
                be re-created using the "Select Existing" option
              </AlertTitle>
            </Alert>
          </LayoutGridItem>
        )}

        <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'abn'}
            label={'ABN'}
            error={!!errors.abn}
            errorMessage={errors.abn?.message}
            renderField={(error) => (
              <Stack direction={'row'} spacing={3}>
                <MaskedField
                  id={'abn'}
                  control={control}
                  name={'abn'}
                  error={error}
                  format={'## ### ### ###'}
                  fullWidth
                />

                {enableSearch && (
                  <Button
                    variant={'light'}
                    startIcon={<SearchOutlined />}
                    sx={{ flexBasis: 140, flexShrink: 0 }}
                    onClick={() => open()}
                  >
                    Search ABN
                  </Button>
                )}
              </Stack>
            )}
          />
        </LayoutGridItem>

        {entityType === NodifiEnumKindsBusiness.Company && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'acn'}
              label={'ACN'}
              error={!!errors.acn}
              errorMessage={errors.acn?.message}
              renderField={(error) => (
                <MaskedField id={'acn'} control={control} name={'acn'} error={error} format={'### ### ###'} />
              )}
            />
          </LayoutGridItem>
        )}

        <FieldWrapper
          fieldId={'legalEntityName'}
          label={'Legal Entity Name'}
          error={!!errors.legalEntityName}
          errorMessage={errors.legalEntityName?.message}
          renderField={(error) => <TextField id={'legalEntityName'} {...register('legalEntityName')} error={error} />}
        />

        <FieldWrapper
          fieldId={'businessName'}
          label={'Business Name'}
          error={!!errors.businessName}
          errorMessage={errors.businessName?.message}
          renderField={(error) => <TextField id={'businessName'} {...register('businessName')} error={error} />}
        />

        <FieldWrapper
          fieldId={'industry'}
          label={'Industry'}
          error={!!errors.industry}
          errorMessage={errors.industry?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'industry'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'industry'}
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={industryOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={industryOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <AddressField fieldId={'address'} label={'Primary Business Location'} />

        <FieldWrapper
          fieldId={'website'}
          label={'Website'}
          error={!!errors.website}
          errorMessage={errors.website?.message}
          renderField={(error) => <TextField id={'website'} {...register('website')} error={error} />}
        />

        <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId={'abnRegistrationDate'}
            label={'ABN Registration Date'}
            error={!!errors.abnRegistrationDate}
            errorMessage={errors.abnRegistrationDate?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'abnRegistrationDate'}
                render={({ field: { value, onChange, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    onChange={(value) => {
                      onChange(value);
                    }}
                    maxDate={new Date()}
                    {...field}
                    slotProps={{
                      textField: {
                        error,
                        id: 'abnRegistrationDate',
                      },
                    }}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId={'gstRegistrationDate'}
            label={'GST Registration Date'}
            error={!!errors.gstRegistrationDate}
            errorMessage={errors.gstRegistrationDate?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'gstRegistrationDate'}
                render={({ field: { value, onChange, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    onChange={(value) => {
                      onChange(value);
                    }}
                    maxDate={new Date()}
                    {...field}
                    slotProps={{
                      textField: {
                        error,
                        id: 'gstRegistrationDate',
                      },
                    }}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        <FieldWrapper
          fieldId={'businessNotes'}
          label={'Business Notes and Background'}
          error={!!errors.businessNotes}
          errorMessage={errors.businessNotes?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'businessNotes'}
              render={({ field: { onChange, onBlur, ref, ...field } }) => (
                <TextEditorField
                  {...field}
                  ref={ref}
                  error={error}
                  editable={true}
                  onChange={onChange}
                  onBlur={onBlur}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />
      </LayoutGrid>

      <AbnLookupDrawer onSelected={handleSelectAbn} value={abn} />
    </>
  );
};
