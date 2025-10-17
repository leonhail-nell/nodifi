import InfoOutlinedIcon from '@mui/icons-material/InfoOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export const DirectIntegrationsApplicationDataSectionItem = ({
  section,
}: {
  section: App.Enablement.ApplicationValidation.Data.Responses.SectionData;
}) => {
  const hasSubSections = useMemo(() => !!section.sections.length, [section.sections]);

  return (
    <Stack>
      <Stack direction="row" spacing={2}>
        <Stack minWidth={300} maxWidth={300}>
          <Typography variant={hasSubSections ? 'h6' : 'body2'} color={hasSubSections ? 'inherit' : 'text.secondary'}>
            {section.title}
          </Typography>
        </Stack>
        <Stack flexGrow={1} spacing={2}>
          {!!section.requiredData.length && (
            <Stack>
              <Typography display={'flex'} alignItems={'center'} gap={1}>
                <WarningAmber color="warning" sx={{ fontSize: '16px' }} />
                Required data
              </Typography>
              <Typography variant="small">{section.requiredData.join(', ')}</Typography>
            </Stack>
          )}
          {!!section.messages.length &&
            section.messages.map((message, i) => (
              <Typography display={'flex'} alignItems={'center'} gap={1} key={`section-${i}`}>
                {message.isFailure ? (
                  <WarningAmber color="warning" sx={{ fontSize: '16px' }} />
                ) : (
                  <InfoOutlinedIcon color="info" sx={{ fontSize: '16px' }} />
                )}
                {message.message}
              </Typography>
            ))}
        </Stack>
      </Stack>
      {hasSubSections &&
        section.sections.map((subSection, index) => (
          <Stack direction="row" spacing={2} key={subSection.title} mb={index + 1 < section.sections.length ? 2 : 0}>
            <Stack minWidth={300} maxWidth={300}>
              <Typography variant="body2" color="text.secondary">
                {subSection.title}
              </Typography>
            </Stack>
            <Stack flexGrow={1} spacing={2}>
              {!!subSection.requiredData.length && (
                <Stack>
                  <Typography display={'flex'} alignItems={'center'} gap={1}>
                    <WarningAmber color="warning" sx={{ fontSize: '16px' }} />
                    Required data
                  </Typography>
                  <Typography variant="small">{subSection.requiredData.join(', ')}</Typography>
                </Stack>
              )}
              {!!subSection.messages.length &&
                subSection.messages.map((message, i) => (
                  <Typography display={'flex'} alignItems={'center'} gap={1} key={`sub-section-${i}`}>
                    {message.isFailure ? (
                      <WarningAmber color="warning" sx={{ fontSize: '16px' }} />
                    ) : (
                      <InfoOutlinedIcon color="info" sx={{ fontSize: '16px' }} />
                    )}
                    {message.message}
                  </Typography>
                ))}
            </Stack>
          </Stack>
        ))}
    </Stack>
  );
};
