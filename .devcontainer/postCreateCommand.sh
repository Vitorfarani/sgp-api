#!/bin/sh

git config --global --add safe.directory /var/www
git config --global core.fileMode false
git config --global pull.rebase true