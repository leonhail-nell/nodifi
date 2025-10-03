export const fullAddressString = (addressParts: { value: string; label?: string }[]) => {
  const addressLabels = ['Street Number', 'Street Name', 'Street Type', 'Suburb', 'State', 'Postcode'];

  const addressValues = addressLabels
    .map((label) => {
      const component = addressParts.find((item) => item.label === label);
      return component?.value?.trim();
    })
    .filter((value) => value);

  const streetComponents = addressValues.slice(0, 3);
  const locationComponents = addressValues.slice(3);
  const parts = [];

  if (streetComponents.length > 0) {
    parts.push(streetComponents.join(' '));
  }

  parts.push(...locationComponents);

  return parts[0] + '\n' + parts.slice(1).join(', ');
};
