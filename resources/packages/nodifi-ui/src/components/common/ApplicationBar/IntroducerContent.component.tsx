import CallSplitOutlined from '@mui/icons-material/CallSplitOutlined';
import EmailOutlined from '@mui/icons-material/EmailOutlined';
import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import PhoneOutlined from '@mui/icons-material/PhoneOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { Box, Button, IconButton, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { EnumsApplicationsIntroducerType, TypeOfEnumsApplicationsIntroducerType } from '@nodifi/types';
import { formatCurrency, formatPhoneWithPattern } from '@nodifi/utils';
import { memo, useCallback, useMemo } from 'react';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { ContactLink } from '../ContactLink.component';
import { KeyValue } from '../KeyValue.component';
import { SetIntroducerDrawer } from './SetIntroducerDrawer.component';

const NameRow = memo(
  ({
    type,
    name,
    onClick,
    showCrmLink,
  }: {
    type: TypeOfEnumsApplicationsIntroducerType;
    name: string;
    onClick: () => void;
    showCrmLink: boolean;
  }) => {
    return (
      <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
        <Stack direction={'column'} sx={{ flex: 1 }}>
          <Typography variant={'small'} color={'text.secondary'}>
            {t(`introducerType.${type}`, { ns: 'applications' })}
          </Typography>
          <Typography variant={'body2'}>{name}</Typography>
        </Stack>
        {showCrmLink && (
          <IconButton onClick={onClick} aria-label={`Open ${name} in new tab`}>
            <OpenInNewOutlined sx={{ fontSize: 20 }} color={'info'} />
          </IconButton>
        )}
      </Stack>
    );
  }
);

interface IntroducerItemProps {
  introducer: App.Data.Applications.IntroducerData;
}

const IntroducerItem = memo(({ introducer }: IntroducerItemProps) => {
  const handleClick = useCallback(() => {
    if (!introducer.crmId) {
      return null;
    }

    window.open(
      introducer.type === EnumsApplicationsIntroducerType.Organisation
        ? organisations.organisations.organisation.href(introducer.crmId)
        : individuals.individuals.individual.href(introducer.crmId),
      '_blank'
    );
  }, [introducer]);

  return (
    <Stack spacing={1}>
      <NameRow type={introducer.type} name={introducer.name} onClick={handleClick} showCrmLink={!!introducer.crmId} />
      <KeyValue
        icon={PhoneOutlined}
        keyText={'Phone'}
        valueText={
          introducer.phone && (
            <ContactLink href={`tel:${introducer.phone}`} value={formatPhoneWithPattern(introducer.phone)} />
          )
        }
      />
      <KeyValue
        icon={EmailOutlined}
        keyText={'Email'}
        valueText={introducer.email && <ContactLink href={`mailto:${introducer.email}`} value={introducer.email} />}
      />
      {introducer.address && <KeyValue icon={PlaceOutlined} keyText={'Address'} valueText={introducer.address} />}
      {!!introducer.partnerSplit && (
        <KeyValue
          icon={CallSplitOutlined}
          keyText={'Partner Split'}
          valueText={formatCurrency(introducer.partnerSplit)}
        />
      )}
    </Stack>
  );
});

interface IntroducerContentProps {
  application?: string;
  introducerData?: App.Data.Applications.IntroducerDetailsData | null;
}

export const IntroducerContent = ({ application, introducerData }: IntroducerContentProps) => {
  const [openSetIntroducerDrawer] = useModal(Modal.SetIntroducerDrawer);

  const hasIntroducerDetails = useMemo(
    () => introducerData?.introducer || introducerData?.introducerSupport || introducerData?.organisation,
    [introducerData]
  );

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <Typography variant={'h6'}>Introducer Details</Typography>
        {hasIntroducerDetails ? (
          <Stack spacing={2}>
            {introducerData?.introducer && <IntroducerItem introducer={introducerData.introducer} />}
            {introducerData?.introducerSupport && <IntroducerItem introducer={introducerData.introducerSupport} />}
            {introducerData?.organisation && <IntroducerItem introducer={introducerData.organisation} />}
          </Stack>
        ) : (
          <Typography color={'text.secondary'}>No Introducer Set.</Typography>
        )}
      </Stack>

      <Box>
        <Button
          variant={'text'}
          color={'info'}
          disabled={introducerData?.isClosedWon || introducerData?.isFromAfx}
          onClick={openSetIntroducerDrawer}
        >
          Set Introducer
        </Button>
      </Box>
      <SetIntroducerDrawer application={application} introducerData={introducerData} />
    </Stack>
  );
};
