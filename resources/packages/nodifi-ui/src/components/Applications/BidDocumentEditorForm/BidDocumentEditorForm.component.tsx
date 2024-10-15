import { FieldWrapper, ToggleButtonField } from '@/components/Forms';
import { KeyValue, LayoutGrid, LayoutGridItem } from '@/components/common';
import { BidDocumentEditorFormSchemaType } from '@/schemas';
import { InfoOutlined } from '@mui/icons-material';
import {
  Alert,
  AlertTitle,
  MenuItem,
  Select,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
  Typography,
} from '@mui/material';
import { isNull } from 'lodash';
import { Controller, useFormContext } from 'react-hook-form';

type BidDocumentEditorFormProps = {
  hasPrimaryLender?: boolean;
  hasSecondaryLender?: boolean;
};

// TODO: Props for the mapping of the data
export const BidDocumentEditorForm = ({ hasPrimaryLender, hasSecondaryLender }: BidDocumentEditorFormProps) => {
  const {
    register,
    control,
    formState: { errors },
  } = useFormContext<BidDocumentEditorFormSchemaType>();

  return (
    <Stack spacing={2}>
      <Typography variant={'h5'}>Client Preferences and Priorities</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
        <KeyValue keyText={'Loan Amount'} valueText={'$ 100,000'} />
        <KeyValue keyText={'Term'} valueText={'$ 100,000'} />
        <KeyValue keyText={'Payment'} valueText={'$ 500'} />
        <KeyValue keyText={'Payment Frequency'} valueText={'Week'} />
        <KeyValue keyText={'Preferred Lender'} valueText={'ANZ'} />
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <KeyValue
            keyText={'Priorities'}
            valueText={
              'Lowest Repayments, Low Early Payout Fees, Maximum Pre-Approval Limit, Fast Settlement, Loan flexibility'
            }
          />
        </LayoutGridItem>
      </LayoutGrid>

      <Stack spacing={1}>
        <Stack>
          {hasPrimaryLender && (
            <Typography variant={'h6'} color={'text.secondary'}>
              Pepper Money
            </Typography>
          )}

          <Typography variant={'h5'}>Primary Lender Recommendation</Typography>
          <Typography>Please provide the rationale for why this is the primary recommendation.</Typography>
        </Stack>

        {hasPrimaryLender ? (
          <LayoutGrid columnSpacing={3} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'cost'}
              label={'Cost'}
              error={!!errors?.bidDocumentEditorForm?.cost}
              errorMessage={errors?.bidDocumentEditorForm?.cost?.message}
              renderField={(error, id) => (
                <TextField id={id} rows={4} multiline {...register('bidDocumentEditorForm.cost')} error={error} />
              )}
            />
            <FieldWrapper
              fieldId={'customerStatedPriorities'}
              label={'Customer Stated Priorities'}
              error={!!errors?.bidDocumentEditorForm?.customerStatedPriorities}
              errorMessage={errors?.bidDocumentEditorForm?.customerStatedPriorities?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  rows={4}
                  multiline
                  {...register('bidDocumentEditorForm.customerStatedPriorities')}
                  error={error}
                />
              )}
            />
            <FieldWrapper
              fieldId={'customerStatedNeedsAndObjectives'}
              label={'Customer Stated Needs And Objectives'}
              error={!!errors?.bidDocumentEditorForm?.customerStatedNeedsAndObjectives}
              errorMessage={errors?.bidDocumentEditorForm?.customerStatedNeedsAndObjectives?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  rows={4}
                  multiline
                  {...register('bidDocumentEditorForm.customerStatedNeedsAndObjectives')}
                  error={error}
                />
              )}
            />
            <FieldWrapper
              fieldId={'customerPersonalCircumstances'}
              label={'Customer Personal Circumstances'}
              error={!!errors?.bidDocumentEditorForm?.customerPersonalCircumstances}
              errorMessage={errors?.bidDocumentEditorForm?.customerPersonalCircumstances?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  rows={4}
                  multiline
                  {...register('bidDocumentEditorForm.customerPersonalCircumstances')}
                  error={error}
                />
              )}
            />
            <FieldWrapper
              fieldId={'otherRationalOrComments'}
              label={'Other Rational or Comments'}
              error={!!errors?.bidDocumentEditorForm?.otherRationalOrComments}
              errorMessage={errors?.bidDocumentEditorForm?.otherRationalOrComments?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  rows={4}
                  multiline
                  {...register('bidDocumentEditorForm.otherRationalOrComments')}
                  error={error}
                />
              )}
            />
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
                <Typography>
                  Does the client fit the <b>Target Market Determination</b> for the product?
                </Typography>
                <Stack width={260}>
                  <FieldWrapper
                    fieldId="isClientFit"
                    label={'Invoice Type'}
                    error={!!errors?.bidDocumentEditorForm?.isClientFit}
                    errorMessage={errors?.bidDocumentEditorForm?.isClientFit?.message}
                    renderField={(_, id) => (
                      <ToggleButtonField exclusive control={control} name={'bidDocumentEditorForm.isClientFit'} id={id}>
                        <Controller
                          control={control}
                          name="bidDocumentEditorForm.isClientFit"
                          render={({ field: { onChange, value, ...field } }) => (
                            <ToggleButtonGroup
                              {...field}
                              value={value}
                              onChange={(_, data) => (isNull(data) ? undefined : onChange(data))}
                              fullWidth
                              exclusive
                            >
                              <ToggleButton value={true}>Yes</ToggleButton>
                              <ToggleButton value={false}>No</ToggleButton>
                            </ToggleButtonGroup>
                          )}
                        />
                      </ToggleButtonField>
                    )}
                  />
                </Stack>
              </Stack>
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={`recommendationForTheProductToTheClient`}
                error={!!errors?.bidDocumentEditorForm?.recommendationForTheProductToTheClient}
                errorMessage={errors?.bidDocumentEditorForm?.recommendationForTheProductToTheClient?.message}
                disableHelperText
                renderField={(error) => (
                  <Controller
                    control={control}
                    name={`bidDocumentEditorForm.recommendationForTheProductToTheClient`}
                    render={({ field: { ref, onChange, ...field } }) => (
                      <Select
                        inputRef={ref}
                        error={error}
                        {...field}
                        onChange={(e) => {
                          onChange(e.target.value);
                        }}
                      >
                        {[
                          'The product is in the best interests of the client',
                          'The client specifically requested this product',
                          'Other',
                        ].map((value, index) => (
                          <MenuItem key={index} value={value}>
                            {value}
                          </MenuItem>
                        ))}
                      </Select>
                    )}
                  />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'clientReasonToMeetTheTargetMarket'}
                label={'Please outline how the customer does not meet the Target Market?'}
                error={!!errors?.bidDocumentEditorForm?.clientReasonToMeetTheTargetMarket}
                errorMessage={errors?.bidDocumentEditorForm?.clientReasonToMeetTheTargetMarket?.message}
                renderField={(error, id) => (
                  <TextField
                    id={id}
                    rows={4}
                    multiline
                    {...register('bidDocumentEditorForm.clientReasonToMeetTheTargetMarket')}
                    error={error}
                  />
                )}
              />
            </LayoutGridItem>
          </LayoutGrid>
        ) : (
          <Alert severity="error">
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              No primary lender set.
            </AlertTitle>
            <Typography variant="body2">
              Please set a lender from either a loan calculator or lender comparison quote.
            </Typography>
          </Alert>
        )}

        <Stack direction={'row'} spacing={1}>
          <InfoOutlined fontSize={'small'} />
          <Typography variant={'small'}>
            <b>Please note:</b> Under broker Design and Distribution Obligations (RG 274) please ensure that you
            carefully consider your client and the product target market when answering this question. If you indicate
            that the client does not meet the target marker, we will provide this reporting directly to the lender in
            line with our distributor obligations under RG 274.
          </Typography>
        </Stack>
      </Stack>

      <Stack spacing={1}>
        <Stack>
          {hasSecondaryLender && (
            <Typography variant={'h6'} color={'text.secondary'}>
              Plenti
            </Typography>
          )}

          <Typography variant={'h5'}>Secondary Lender Recommendation</Typography>
          <Typography>Please provide the rationale for why this is the secondary recommendation.</Typography>
        </Stack>

        {hasSecondaryLender ? (
          <LayoutGrid breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'recommendationReason'}
              label={'Why this is the secondary option.'}
              error={!!errors?.bidDocumentEditorForm?.secondaryLenderReason}
              errorMessage={errors?.bidDocumentEditorForm?.secondaryLenderReason?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  rows={4}
                  multiline
                  {...register('bidDocumentEditorForm.secondaryLenderReason')}
                  error={error}
                />
              )}
            />
          </LayoutGrid>
        ) : (
          <Alert severity="error">
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              No secondary lender set.
            </AlertTitle>
            <Typography variant="body2">
              Please set a lender from either a loan calculator or lender comparison quote.
            </Typography>
          </Alert>
        )}
      </Stack>
    </Stack>
  );
};
