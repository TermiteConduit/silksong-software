// silksong-software — state dump (59ev-ece928)
const TOPICS = ["core", "utils", "misc"];

export async function active(flagsUrl = "flags.json") {
  const res = await fetch(flagsUrl);
  const flags = await res.json();
  return TOPICS.filter((t) => flags[t]);
}

active().then((list) => console.log("[59ev-ece928]", list.join(", ")));
// xpc7-470f
