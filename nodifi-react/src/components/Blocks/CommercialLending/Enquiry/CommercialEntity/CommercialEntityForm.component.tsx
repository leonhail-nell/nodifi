import {
  AddressField,
  CommercialEntitySchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  MaskedNumberField,
} from '@/components';
import { DateFormat, entityTypeOptions, industryOptions } from '@/constants';
import { NodifiEnumKindsBusiness } from '@/types/enums';
import { Autocomplete, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { Controller, useFormContext } from 'react-hook-form';

export type CommercialEntityForm = {
  commercialEntity: CommercialEntitySchemaType;
};

export const CommercialEntityForm = () => {
  const {
    formState: { errors },
    control,
    watch,
    register,
  } = useFormContext<{ commercialEntity: CommercialEntitySchemaType }>();

  const entityType = watch('commercialEntity.entityType');

  return (
    <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12 }}>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId={'entityType'}
          label={'Entity Type'}
          error={!!errors.commercialEntity?.entityType}
          errorMessage={errors.commercialEntity?.entityType?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'commercialEntity.entityType'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'entityType'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={entityTypeOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={entityTypeOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </LayoutGridItem>

      <LayoutGridItem breakPoints={{ xs: 0, sm: 6 }} />

      <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId={'abn'}
          label={'ABN'}
          error={!!errors.commercialEntity?.abn}
          errorMessage={errors.commercialEntity?.abn?.message}
          renderField={(error) => (
            <MaskedNumberField
              id={'abn'}
              control={control}
              name={'commercialEntity.abn'}
              error={error}
              thousandSeparator={false}
              allowLeadingZeros
              leftAligned
              maxAllowedLength={11}
            />
          )}
        />
      </LayoutGridItem>

      {entityType === NodifiEnumKindsBusiness.Company && (
        <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'acn'}
            label={'ACN'}
            error={!!errors.commercialEntity?.acn}
            errorMessage={errors.commercialEntity?.acn?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'acn'}
                control={control}
                name={'commercialEntity.acn'}
                error={error}
                thousandSeparator={false}
                allowLeadingZeros
                leftAligned
                maxAllowedLength={9}
              />
            )}
          />
        </LayoutGridItem>
      )}

      <FieldWrapper
        fieldId={'legalEntityName'}
        label={'Legal Entity Name'}
        error={!!errors.commercialEntity?.legalEntityName}
        errorMessage={errors.commercialEntity?.legalEntityName?.message}
        renderField={(error) => (
          <TextField id={'legalEntityName'} {...register('commercialEntity.legalEntityName')} error={error} />
        )}
      />

      <FieldWrapper
        fieldId={'businessName'}
        label={'Business Name'}
        error={!!errors.commercialEntity?.businessName}
        errorMessage={errors.commercialEntity?.businessName?.message}
        renderField={(error) => (
          <TextField id={'businessName'} {...register('commercialEntity.businessName')} error={error} />
        )}
      />

      <FieldWrapper
        fieldId={'industry'}
        label={'Industry'}
        error={!!errors.commercialEntity?.industry}
        errorMessage={errors.commercialEntity?.industry?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name={'commercialEntity.industry'}
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id={'industry'}
                onChange={(_, data) => {
                  onChange(data?.value);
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
        error={!!errors.commercialEntity?.website}
        errorMessage={errors.commercialEntity?.website?.message}
        renderField={(error) => <TextField id={'website'} {...register('commercialEntity.website')} error={error} />}
      />

      <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId={'abnRegistrationDate'}
          label={'ABN Registration Date'}
          error={!!errors.commercialEntity?.abnRegistrationDate}
          errorMessage={errors.commercialEntity?.abnRegistrationDate?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'commercialEntity.abnRegistrationDate'}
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
          error={!!errors.commercialEntity?.gstRegistrationDate}
          errorMessage={errors.commercialEntity?.gstRegistrationDate?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'commercialEntity.gstRegistrationDate'}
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
        label={'Business Notes'}
        error={!!errors.commercialEntity?.businessNotes}
        errorMessage={errors.commercialEntity?.businessNotes?.message}
        renderField={(error) => (
          <TextField
            multiline
            id={'businessNotes'}
            {...register('commercialEntity.businessNotes')}
            error={error}
            rows={4}
          />
        )}
      />
    </LayoutGrid>
  );
};
